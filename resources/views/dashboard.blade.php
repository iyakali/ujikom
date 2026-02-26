<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard User</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700">Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
                <p class="mt-2 text-gray-600">Role Anda: <strong>{{ auth()->user()->role }}</strong></p>
                <p class="mt-2 text-gray-600">Total produk tersedia: <strong>{{ $totalProducts }}</strong></p>
                <p class="mt-2 text-sm text-gray-500">Akses user biasa hanya baca data produk.</p>
                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="rounded bg-blue-600 px-4 py-2 text-white">Lihat Produk</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
