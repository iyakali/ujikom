<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-200 text-gray-900 antialiased">
    <header class="flex items-center justify-between border-b border-gray-300 bg-white px-6 py-4 sm:px-8">
        <div class="flex items-center gap-2 text-lg font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 7h12l-1 12H7L6 7Z" />
                <path d="M9 7V5a3 3 0 0 1 6 0v2" />
            </svg>
            {{ config('app.name', 'Store') }}
        </div>
        <nav class="hidden items-center gap-6 text-sm text-gray-500 md:flex">
            <span class="cursor-pointer hover:text-gray-900">Home</span>
            <span class="cursor-pointer hover:text-gray-900">Categories</span>
            <span class="cursor-pointer hover:text-gray-900">Support</span>
        </nav>
    </header>

    <main class="flex min-h-[calc(100vh-130px)] items-center justify-center px-4 py-8">
        <div class="w-full max-w-[420px] rounded-xl border border-gray-300 bg-white p-6 shadow-sm">
            <div class="mb-6 text-center">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-gray-900 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 7h12l-1 12H7L6 7Z" />
                        <path d="M9 7V5a3 3 0 0 1 6 0v2" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold">Welcome Back</h1>
                <p class="mt-1 text-sm text-gray-500">Masuk ke akun Anda untuk melanjutkan belanja</p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="my-5 grid grid-cols-3 overflow-hidden rounded-lg border border-gray-300 text-sm font-semibold">
                @php($activeRole = old('role', 'user'))
                @foreach (['user' => 'USER', 'staff' => 'STAFF', 'admin' => 'ADMIN'] as $value => $label)
                    <button type="button" data-role-value="{{ $value }}" class="role-tab px-2 py-2.5 transition {{ $activeRole === $value ? 'bg-white text-gray-900' : 'bg-gray-100 text-gray-600' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                @csrf
                <input type="hidden" name="role" id="selected_role" value="{{ $activeRole }}">

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="nama@email.com"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="mb-1.5 flex justify-between">
                        <label for="password" class="text-sm font-medium">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-gray-500 hover:text-gray-900">Lupa sandi?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200">
                        <button type="button" id="toggle_password" class="absolute inset-y-0 right-3 text-sm text-gray-500 hover:text-gray-900" aria-label="Toggle password visibility">👁</button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-gray-900 focus:ring-gray-400">
                    Ingat saya
                </label>

                <button type="submit" class="mt-1 w-full rounded-lg bg-gray-900 py-2.5 text-sm font-medium text-white transition hover:opacity-90">
                    Login
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-gray-900 hover:underline">Daftar</a>
            </p>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-gray-500">
        © 2024 E-Commerce Store Platform. All rights reserved.
    </footer>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('toggle_password');
            const roleInput = document.getElementById('selected_role');
            const roleTabs = document.querySelectorAll('.role-tab');

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    togglePasswordBtn.textContent = isPassword ? '🙈' : '👁';
                });
            }

            roleTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const selectedRole = tab.getAttribute('data-role-value');
                    roleInput.value = selectedRole;

                    roleTabs.forEach(function (item) {
                        item.classList.remove('bg-white', 'text-gray-900');
                        item.classList.add('bg-gray-100', 'text-gray-600');
                    });

                    tab.classList.remove('bg-gray-100', 'text-gray-600');
                    tab.classList.add('bg-white', 'text-gray-900');
                });
            });
        })();
    </script>
</body>
</html>
