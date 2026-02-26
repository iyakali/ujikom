<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ShopCentral') }} - Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-200 text-gray-900 antialiased">
    <header class="flex items-center justify-between border-b border-gray-300 bg-white px-6 py-3.5 sm:px-8">
        <div class="flex items-center gap-2 text-[31px] font-bold leading-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 7h12l-1 12H7L6 7Z" />
                <path d="M9 7V5a3 3 0 0 1 6 0v2" />
            </svg>
            <span class="text-[32px]">ShopCentral</span>
        </div>
        <nav class="flex items-center gap-8 text-sm text-gray-600">
            <span class="cursor-pointer hover:text-gray-900">Beranda</span>
            <span class="cursor-pointer hover:text-gray-900">Produk</span>
            <span class="cursor-pointer hover:text-gray-900">Bantuan</span>
            <a href="{{ route('login') }}" class="rounded-lg bg-gray-900 px-4 py-2 font-semibold text-white">Masuk</a>
        </nav>
    </header>

    <main class="flex min-h-[calc(100vh-120px)] items-center justify-center px-4 py-10">
        <div class="w-full max-w-[448px] rounded-xl border border-gray-300 border-t-4 border-t-emerald-500 bg-white p-8 shadow-sm">
            <div class="mb-7 text-center">
                <h1 class="text-[42px] font-bold leading-tight text-gray-900">Buat Akun Baru</h1>
                <p class="mx-auto mt-2 max-w-sm text-sm text-gray-500">
                    Bergabunglah dengan ribuan pengguna lainnya di platform kami.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        placeholder="nama@email.com"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200">
                        <button type="button" id="toggle_password" class="absolute inset-y-0 right-3 text-sm text-gray-500 hover:text-gray-900" aria-label="Toggle password visibility">👁</button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Ulangi kata sandi Anda"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200">
                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="mt-1 w-full rounded-lg bg-gray-900 py-2.5 text-sm font-semibold text-white transition hover:opacity-90">
                    Daftar Sekarang
                </button>

                <div class="pt-4 text-center text-sm text-gray-500 border-t border-gray-200">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:underline">Masuk di sini</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-gray-500">
        © 2023 ShopCentral E-Commerce. Hak Cipta Dilindungi.
    </footer>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('toggle_password');

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    togglePasswordBtn.textContent = isPassword ? '🙈' : '👁';
                });
            }
        })();
    </script>
</body>
</html>
