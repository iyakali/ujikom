<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#0b1739]">Backup & Restore Database</h2>
                <p class="text-sm text-gray-500">Kelola salinan data dan pemulihan database dengan aman.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-[#eaf1ff] px-3 py-1 text-xs font-semibold text-[#1d4ed8]">
                Admin Utility
            </span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total File Backup</p>
                    <p class="mt-2 text-2xl font-bold text-[#0b1739]">{{ $stats['total_files'] ?? 0 }}</p>
                </div>
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total Ukuran</p>
                    <p class="mt-2 text-2xl font-bold text-[#0b1739]">{{ number_format((($stats['total_size'] ?? 0) / 1024 / 1024), 2) }} MB</p>
                </div>
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Backup Terakhir</p>
                    <p class="mt-2 text-sm font-semibold text-[#0b1739]">{{ $stats['last_backup_at'] ?? '-' }}</p>
                </div>
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Status Sistem</p>
                    <p class="mt-2 inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">Ready</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="rounded-xl border border-[#e7eeff] bg-white p-6 shadow-sm">
                    <div class="mb-5 border-b border-[#e7eeff] pb-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#1d4ed8]">Backup Database</p>
                        <p class="text-sm text-gray-500">Buat file cadangan database (.sql) dan simpan ke server.</p>
                    </div>

                    <div class="mb-4 rounded-lg border border-[#dfe8ff] bg-[#f8fbff] px-4 py-3 text-xs text-gray-600">
                        Sistem akan menjalankan <strong>mysqldump</strong> sesuai konfigurasi DB saat ini.
                    </div>

                    <form action="{{ route('admin.backup.run') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-[#2563eb] px-4 py-2 text-sm font-medium text-white hover:bg-[#1d4ed8]">
                            Generate Backup
                        </button>
                    </form>
                </div>

                <div class="rounded-xl border border-[#e7eeff] bg-white p-6 shadow-sm">
                    <div class="mb-5 border-b border-[#e7eeff] pb-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#1d4ed8]">Restore Database</p>
                        <p class="text-sm text-gray-500">Unggah file SQL untuk memulihkan struktur dan data database.</p>
                    </div>

                    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                        Peringatan: proses restore dapat menimpa data yang ada saat ini.
                    </div>

                    <form action="{{ route('admin.restore.run') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-500">File SQL</label>
                            <input type="file" name="sql_file" accept=".sql" class="block w-full rounded-lg border border-gray-300 p-2 text-sm" required>
                        </div>
                        <button type="submit" class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700" onclick="return confirm('Lanjut restore database? Data saat ini bisa tertimpa.')">
                            Restore Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-[#e7eeff] bg-white shadow-sm">
                <div class="border-b border-[#e7eeff] bg-[#f8fbff] px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#1d4ed8]">Riwayat Backup</p>
                    <p class="text-sm text-gray-500">Daftar file backup terbaru yang tersimpan pada sistem.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#f4f7ff] text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Nama File</th>
                                <th class="px-4 py-3 text-left font-semibold">Ukuran</th>
                                <th class="px-4 py-3 text-left font-semibold">Waktu Backup</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($backupFiles as $file)
                                <tr class="border-b border-gray-100 align-top hover:bg-[#f8fbff]">
                                    <td class="px-4 py-3 font-medium text-[#0b1739]">{{ $file['name'] }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ number_format($file['size'] / 1024, 2) }} KB</td>
                                    <td class="px-4 py-3 text-gray-500">{{ $file['modified_at'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500">Belum ada file backup.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
