<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#0b1739]">Tambah User</h2>
                <p class="text-sm text-gray-500">Buat akun admin, petugas, atau user baru.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Kembali</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-3">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-xl border border-[#e7eeff] bg-white p-6 shadow-sm">
                <div class="mb-5 border-b border-[#e7eeff] pb-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#1d4ed8]">Form User Baru</p>
                    <p class="text-sm text-gray-500">Lengkapi data akun berikut, lalu simpan.</p>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" required>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" required>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" required>
                        <p class="mt-1 text-xs text-gray-500">Minimal 6 karakter.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Role</label>
                            <select name="role" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" required>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                                <option value="staff" @selected(old('role') === 'staff')>Staff</option>
                                <option value="user" @selected(old('role', 'user') === 'user')>User</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="w-full rounded-lg border-gray-300 text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" required>
                                <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                                <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="rounded-lg border border-[#dfe8ff] bg-[#f8fbff] px-4 py-3 text-xs text-gray-600">
                        Tips: gunakan role <strong>admin</strong> untuk akses penuh, <strong>staff</strong> untuk operasional, dan <strong>user</strong> untuk akun pelanggan.
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-[#2563eb] px-4 py-2 text-sm font-medium text-white hover:bg-[#1d4ed8]">Simpan User</button>
                        <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>