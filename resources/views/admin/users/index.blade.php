<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#0b1739]">Kelola User</h2>
                <p class="text-sm text-gray-500">Atur akun admin, petugas, dan user dalam satu panel.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#2563eb] px-4 py-2 text-sm font-medium text-white hover:bg-[#1d4ed8]">
                + Tambah User
            </a>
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

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total User</p>
                    <p class="mt-2 text-2xl font-bold text-[#0b1739]">{{ $stats['total'] ?? 0 }}</p>
                </div>
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Admin</p>
                    <p class="mt-2 text-2xl font-bold text-[#0b1739]">{{ $stats['admin'] ?? 0 }}</p>
                </div>
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Petugas</p>
                    <p class="mt-2 text-2xl font-bold text-[#0b1739]">{{ $stats['staff'] ?? 0 }}</p>
                </div>
                <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">User Aktif</p>
                    <p class="mt-2 text-2xl font-bold text-green-600">{{ $stats['active'] ?? 0 }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-[#e7eeff] bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-500">Cari User</label>
                        <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama atau email..." class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-500">Role</label>
                        <select name="role" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]">
                            <option value="">Semua Role</option>
                            <option value="admin" @selected(($role ?? '') === 'admin')>Admin</option>
                            <option value="staff" @selected(($role ?? '') === 'staff')>Petugas</option>
                            <option value="user" @selected(($role ?? '') === 'user')>User</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-500">Status</label>
                        <select name="status" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(($status ?? '') === 'active')>Active</option>
                            <option value="inactive" @selected(($status ?? '') === 'inactive')>Inactive</option>
                        </select>
                    </div>
                    <div class="md:col-span-4 flex flex-wrap gap-2 pt-1">
                        <button type="submit" class="rounded-lg bg-[#2563eb] px-4 py-2 text-sm font-medium text-white hover:bg-[#1d4ed8]">Terapkan Filter</button>
                        <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Reset</a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden rounded-xl border border-[#e7eeff] bg-white shadow-sm">
                <div class="border-b border-[#e7eeff] bg-[#f8fbff] px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#1d4ed8]">Daftar Akun</p>
                    <p class="text-sm text-gray-500">Menampilkan {{ $users->count() }} data dari total {{ $users->total() }} user.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#f4f7ff] text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Nama</th>
                                <th class="px-4 py-3 text-left font-semibold">Email</th>
                                <th class="px-4 py-3 text-left font-semibold">Role</th>
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                                <th class="px-4 py-3 text-left font-semibold">Terdaftar</th>
                                <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b border-gray-100 align-top hover:bg-[#f8fbff]">
                                    <td class="px-4 py-3 font-medium text-[#0b1739]">{{ $user->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : ($user->role === 'staff' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                            {{ strtoupper($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-500">{{ optional($user->created_at)->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="rounded-md bg-amber-100 px-3 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-200">Edit</a>

                                            @if (auth()->id() !== $user->id)
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus user ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-md bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-200">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400">Akun sendiri</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Data user belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>