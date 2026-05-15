@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Edit Produk</h1>
            <p class="text-gray-600">Ubah data produk</p>
        </div>

        <div class="bg-white shadow rounded-lg">
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    
                    <!-- KATEGORI -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- TOPING (BARU - OPSIONAL) -->
                    <div>
                        <label for="toping" class="block text-sm font-medium text-gray-700">
                            Toping (Opsional)
                        </label>
                        <input type="text" id="toping" name="toping"
                            value="{{ old('toping', $product->toping ?? '') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
                            placeholder="Contoh: Keju, Telur, Sosis">
                    </div>

                    <!-- NAMA PRODUK -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Nama Produk <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required
                            value="{{ old('name', $product->name) }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
                            placeholder="Contoh: Indomie Goreng">
                    </div>

                    <!-- HARGA JUAL -->
                    <div>
                        <label for="sell_price" class="block text-sm font-medium text-gray-700">
                            Harga Jual <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="sell_price" name="sell_price" required step="0.01" min="0"
                            value="{{ old('sell_price', $product->sell_price) }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
                            placeholder="0">
                    </div>

                    <!-- STOK -->
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="stock" name="stock" required min="0"
                            value="{{ old('stock', $product->stock) }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
                            placeholder="0">
                    </div>

                    <!-- FOTO PRODUK -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700">
                            Foto Produk
                        </label>

                        @if ($product->image)
                            <div class="mt-2 mb-3">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="w-32 h-32 object-cover rounded-md border">
                            </div>
                        @endif

                        <input type="file" id="image" name="image" accept="image/*"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">

                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('products.index') }}"
                        class="px-4 py-2 border border-gray-300 text-gray-700 bg-gray-50 rounded-md">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-4 py-2 border border-indigo-300 text-indigo-700 bg-indigo-50 rounded-md">
                        Update
                    </button>

                    <button type="button" onclick="showDeleteModal()"
                        class="px-4 py-2 border border-red-300 text-red-700 bg-red-50 rounded-md">
                        Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div id="deleteProductModal" x-data="{ show: false }" x-show="show" x-cloak
        class="fixed inset-0 bg-gray-600 bg-opacity-50 z-50" @click.self="show = false">
        <div class="relative top-20 mx-auto p-5 w-96 bg-white rounded-md">
            <h3 class="text-lg font-medium">Hapus Produk</h3>
            <p class="mb-4">Yakin mau hapus?</p>

            <form action="{{ route('products.destroy', $product) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="flex justify-end space-x-3">
                    <button type="button" @click="show = false"
                        class="bg-gray-300 px-4 py-2 rounded">
                        Batal
                    </button>

                    <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded">
                        Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showDeleteModal() {
            const modal = document.getElementById('deleteProductModal');
            const tryOpen = () => {
                if (modal && modal.__x) {
                    modal.__x.$data.show = true;
                } else {
                    setTimeout(tryOpen, 10);
                }
            };
            tryOpen();
        }
    </script>
@endsection