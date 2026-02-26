<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Staff Dashboard</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <p class="text-gray-700">Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
                <p class="mt-2 text-gray-600">Total produk saat ini: <strong>{{ $totalProducts }}</strong></p>
                <p class="mt-2 text-sm text-gray-500">Staff hanya bisa melihat dan mengedit produk.</p>
            </div>
        </div>
    </div>
</x-app-layout>
