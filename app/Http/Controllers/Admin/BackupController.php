<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BackupController extends Controller
{
    private function getMysqlBinary(string $binary): string
    {
        $projectRoot = dirname(base_path(), 2);

        $candidates = [
            'C:/xampp/mysql/bin/'.$binary,
            'C:/xampp12/mysql/bin/'.$binary,
            str_replace('\\', '/', $projectRoot).'/mysql/bin/'.$binary,
        ];

        foreach ($candidates as $path) {
            if (File::exists($path)) {
                return '"'.$path.'"';
            }
        }

        $whereResult = trim((string) @shell_exec('where '.$binary.' 2>NUL'));
        if ($whereResult !== '') {
            $firstPath = str_replace('\\', '/', strtok($whereResult, PHP_EOL));

            return '"'.$firstPath.'"';
        }

        return $binary;
    }

    private function getMysqlConfig(): array
    {
        $connectionName = (string) Config::get('database.default', 'mysql');
        $connection = (array) Config::get('database.connections.'.$connectionName, []);

        return [
            'host' => (string) ($connection['host'] ?? '127.0.0.1'),
            'port' => (string) ($connection['port'] ?? '3306'),
            'database' => (string) ($connection['database'] ?? ''),
            'username' => (string) ($connection['username'] ?? ''),
            'password' => (string) ($connection['password'] ?? ''),
        ];
    }

    public function index()
    {
        $backupFiles = File::exists(storage_path('app/backups'))
            ? collect(File::files(storage_path('app/backups')))
                ->sortByDesc(fn ($file) => $file->getMTime())
                ->map(fn ($file) => [
                    'name' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'modified_at' => date('Y-m-d H:i:s', $file->getMTime()),
                ])
                ->values()
            : collect();

        $stats = [
            'total_files' => $backupFiles->count(),
            'total_size' => (int) $backupFiles->sum('size'),
            'last_backup_at' => $backupFiles->first()['modified_at'] ?? null,
        ];

        return view('admin.backup.index', compact('backupFiles', 'stats'));
    }

    public function backup()
    {
        if (Config::get('database.default') !== 'mysql') {
            return back()->with('error', 'Fitur backup hanya mendukung koneksi database MySQL.');
        }

        $backupDir = storage_path('app/backups');

        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $dbConfig = $this->getMysqlConfig();
        $dbHost = $dbConfig['host'];
        $dbPort = $dbConfig['port'];
        $dbName = $dbConfig['database'];
        $dbUser = $dbConfig['username'];
        $dbPass = $dbConfig['password'];

        if ($dbName === '' || $dbUser === '') {
            return back()->with('error', 'Konfigurasi database belum lengkap.');
        }

        $filename = 'backup_'.date('Ymd_His').'.sql';
        $fullPath = $backupDir.DIRECTORY_SEPARATOR.$filename;

        $mysqldump = $this->getMysqlBinary('mysqldump.exe');

        $command = sprintf(
            '%s --host=%s --port=%s --user=%s --password=%s --skip-comments --result-file=%s %s 2>&1',
            $mysqldump,
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($fullPath),
            escapeshellarg($dbName)
        );

        exec($command, $output, $resultCode);

        if ($resultCode !== 0 || ! File::exists($fullPath) || File::size($fullPath) === 0) {
            if (File::exists($fullPath) && File::size($fullPath) === 0) {
                File::delete($fullPath);
            }

            $errorMessage = trim(implode(PHP_EOL, $output));

            return back()->with('error', 'Backup database gagal dibuat. '.($errorMessage !== '' ? $errorMessage : 'Pastikan mysqldump tersedia dan konfigurasi DB benar.'));
        }

        return response()->download($fullPath)->deleteFileAfterSend(false);
    }

    public function restore(Request $request)
    {
        if (Config::get('database.default') !== 'mysql') {
            return back()->with('error', 'Fitur restore hanya mendukung koneksi database MySQL.');
        }

        $request->validate([
            'sql_file' => ['required', 'file', 'max:10240'],
        ]);

        $uploaded = $request->file('sql_file');
        $ext = strtolower((string) $uploaded->getClientOriginalExtension());

        if ($ext !== 'sql') {
            return back()->with('error', 'File harus berformat .sql');
        }

        $restoreDir = storage_path('app/backups/restore');
        if (! File::exists($restoreDir)) {
            File::makeDirectory($restoreDir, 0755, true);
        }

        $safeName = 'restore_'.date('Ymd_His').'_'.Str::random(6).'.sql';
        $uploaded->move($restoreDir, $safeName);
        $sqlFilePath = $restoreDir.DIRECTORY_SEPARATOR.$safeName;

        $dbConfig = $this->getMysqlConfig();
        $dbHost = $dbConfig['host'];
        $dbPort = $dbConfig['port'];
        $dbName = $dbConfig['database'];
        $dbUser = $dbConfig['username'];
        $dbPass = $dbConfig['password'];

        if ($dbName === '' || $dbUser === '') {
            return back()->with('error', 'Konfigurasi database belum lengkap.');
        }

        $mysql = $this->getMysqlBinary('mysql.exe');

        $command = sprintf(
            '%s --host=%s --port=%s --user=%s --password=%s %s < %s 2>&1',
            $mysql,
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($sqlFilePath)
        );

        exec($command, $output, $resultCode);

        if ($resultCode !== 0) {
            $errorMessage = trim(implode(PHP_EOL, $output));

            return back()->with('error', 'Restore database gagal. '.($errorMessage !== '' ? $errorMessage : 'Periksa file SQL dan konfigurasi MySQL.'));
        }

        return back()->with('success', 'Restore database berhasil.');
    }
}
