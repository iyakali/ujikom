<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Produk (Staff)</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-3">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <form action="{{ route('staff.products.update', $product) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm mb-1">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full rounded border-gray-300" required>
                    </div>

                    <div>
                        <label class="block text-sm mb-1">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full rounded border-gray-300">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm mb-1">Harga</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" class="w-full rounded border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="w-full rounded border-gray-300" required>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Update</button>
                        <a href="{{ route('staff.products.index') }}" class="rounded bg-gray-500 px-4 py-2 text-white">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
