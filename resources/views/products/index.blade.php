@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Produk</h1>
                <p class="text-gray-600 text-sm sm:text-base">Kelola data produk</p>
            </div>

            <a href="{{ route('products.create') }}"
                class="inline-flex items-center px-3 sm:px-4 py-2 border border-indigo-300 text-indigo-700 bg-indigo-50 hover:bg-indigo-100 hover:border-indigo-400 rounded-md transition-colors duration-200 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                Tambah Produk
            </a>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white shadow rounded-lg p-4 sm:p-6 mb-6">
            <form method="GET" action="{{ route('products.index') }}"
                class="flex flex-col lg:flex-row gap-4">

                <!-- SEARCH -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>

                    <input type="text" name="search" placeholder="Cari nama produk..."
                        value="{{ $search }}"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md
                        focus:outline-none focus:ring-2 focus:ring-indigo-500
                        focus:border-indigo-500 text-sm sm:text-base">
                </div>

                <!-- FILTER -->
                <select name="category"
                    class="w-full lg:w-56 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm sm:text-base">

                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ $category == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <!-- BUTTON -->
                <button type="submit"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">
                    Cari
                </button>
            </form>
        </div>

        <!-- Products Table -->
        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="w-full table-auto divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>

                        <th
                            class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Gambar
                        </th>

                        <th
                            class="px-8 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama Produk
                        </th>

                        <th
                            class="px-8 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">
                            Kategori
                        </th>

                        <th
                            class="px-8 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Harga
                        </th>

                        <th
                            class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Stok
                        </th>

                        <th
                            class="px-8 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>

                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">

                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">

                            <!-- GAMBAR -->
                            <td class="px-6 py-5">
                                <div class="flex justify-center">
                                    @if ($product->image)
                                        <img src="{{ Storage::url($product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="w-16 h-16 object-cover rounded-xl border border-gray-200 shadow-sm">
                                    @else
                                        <div
                                            class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center text-xs text-gray-400 border">
                                            No Image
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- NAMA -->
                            <td class="px-8 py-5">
                                <div class="text-sm font-semibold text-gray-900 leading-relaxed">
                                    {{ $product->name }}
                                </div>
                            </td>

                            <!-- KATEGORI -->
                            <td class="px-8 py-5 hidden md:table-cell">
                                <div class="text-sm text-gray-600">
                                    {{ $product->category->name }}
                                </div>
                            </td>

                            <!-- HARGA -->
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">
                                    {{ $product->formatted_sell_price }}
                                </div>
                            </td>

                            <!-- STOK -->
                            <td class="px-6 py-5 text-center">
                                <span
                                    class="inline-flex items-center justify-center min-w-[45px] px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $product->stock <= 5
                                        ? 'bg-red-100 text-red-700'
                                        : 'bg-green-100 text-green-700' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>

                            <!-- AKSI -->
                            <td class="px-8 py-5">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('products.edit', $product) }}"
                                        class="inline-flex items-center px-3 py-2 text-sm border border-indigo-300 text-indigo-700 bg-indigo-50 hover:bg-indigo-100 hover:border-indigo-400 rounded-lg transition-all duration-200">

                                        <svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>

                                        </svg>

                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}"
                                        method="POST" class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-2 text-sm border border-red-300 text-red-700 bg-red-50 hover:bg-red-100 hover:border-red-400 rounded-lg transition-all duration-200"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">

                                            <svg class="w-4 h-4 mr-1"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>

                                            </svg>

                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-6 py-6 text-center text-sm text-gray-500">
                                Tidak ada produk ditemukan
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div
                    class="bg-white px-4 sm:px-6 py-3 flex items-center justify-between border-t border-gray-200">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection