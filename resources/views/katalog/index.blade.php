@extends('layouts.app')

@section('title', 'Miener')

@section('content')

@php
    $cart = session('cart', []);
    $cartCount = collect($cart)->sum('qty');
    $cartTotal = collect($cart)->sum(function ($item) {
        return $item['price'] * $item['qty'];
    });
@endphp
<div class="min-h-screen bg-gray-100">

    <!-- ========================= -->
    <!-- NAVBAR -->
    <!-- ========================= -->

    <div class="bg-white shadow-md">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- LOGO -->
            <div>

                <h1 class="text-3xl font-black text-orange-500">
                    Miener
                </h1>

                <p class="text-sm text-gray-400">
                    Mie Pedas Premium
                </p>

            </div>

            <!-- MENU -->
            <div class="hidden md:flex items-center gap-10 font-bold text-gray-700">

                <a href="{{ route('customer.dashboard') }}"
                    class="hover:text-orange-500 transition">

                    Home

                </a>

                <a href="{{ route('katalog.index') }}"
                    class="text-orange-500 transition">

                    Katalog Menu

                </a>

            </div>

            <!-- BUTTON -->
            <a href="{{ route('cart.index') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl font-bold transition">

                🛒 Keranjang

                @if(session('cart'))
                    ({{ count(session('cart')) }})
                @endif

            </a>

        </div>

    </div>

    <!-- ========================= -->
    <!-- HERO -->
    <!-- ========================= -->

    <div class="max-w-7xl mx-auto px-6 mt-8">

        <div class="relative overflow-hidden rounded-3xl shadow-xl">

            <!-- GAMBAR HERO -->
            <img src="/images/miener menu.png"
                 alt="Mie"
                 class="w-full h-[400px] object-cover">

            <!-- OVERLAY -->
            <div class="absolute inset-0 bg-black/40"></div>

            <!-- TEXT -->
            <div class="absolute bottom-10 left-10 text-white">

                <h1 class="text-5xl font-black">
                    Miener Menu
                </h1>

                <p class="mt-3 text-lg text-white/90">
                    Mie enak, pedas, dan bikin nagih 🔥
                </p>

            </div>

        </div>

    </div>

    <!-- ========================= -->
    <!-- CATEGORY -->
    <!-- ========================= -->

    <div class="max-w-7xl mx-auto px-6 mt-8">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

    <a href="{{ route('katalog.index', ['kategori' => 'makanan']) }}"
        class="bg-white rounded-2xl p-5 shadow text-center font-bold hover:bg-orange-50 hover:text-orange-500 transition">
        🍜 Makanan
    </a>

    <a href="{{ route('katalog.index', ['kategori' => 'minuman']) }}"
        class="bg-white rounded-2xl p-5 shadow text-center font-bold hover:bg-orange-50 hover:text-orange-500 transition">
        🥤 Minuman
    </a>

    <a href="{{ route('katalog.index', ['kategori' => 'toping']) }}"
        class="bg-white rounded-2xl p-5 shadow text-center font-bold hover:bg-orange-50 hover:text-orange-500 transition">
        🧂 Toping
    </a>

</div>

    <!-- ========================= -->
    <!-- PRODUK -->
    <!-- ========================= -->

    <div class="max-w-7xl mx-auto px-6 py-12">

        <h2 class="text-3xl font-black text-gray-800 mb-8">
            Menu 
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @foreach ($products as $product)

            <!-- CARD -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300">

                <!-- GAMBAR PRODUK -->
                <div class="overflow-hidden">

                    <img src="{{ Storage::url($product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-56 object-cover hover:scale-110 transition duration-500">

                </div>

                <!-- CONTENT -->
                <div class="p-5">

                    <!-- CATEGORY -->
                    <span class="bg-orange-100 text-orange-500 text-xs px-3 py-1 rounded-full font-bold">

                        {{ $product->category->name }}

                    </span>

                    <!-- TITLE -->
                    <h3 class="text-2xl font-black text-gray-800 mt-4">

                        {{ $product->name }}

                    </h3>

                    <!-- DESC -->
                    <p class="text-gray-400 mt-2">
                        Mie spesial dengan rasa premium dan pedas nikmat.
                    </p>

                    <!-- PRICE -->
                    <h2 class="text-2xl font-black text-orange-500 mt-5">

    {{ $product->formatted_sell_price }}

</h2>

<!-- STOK -->
<p class="mt-3 inline-block bg-orange-100 text-orange-600 text-xs font-bold px-3 py-1 rounded-full">

    Stok {{ $product->stock }}

</p>

                    <!-- BUTTON -->
                    <div class="grid grid-cols-2 gap-3 mt-5">

    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf

        <input type="hidden" name="stay" value="1">

        <input type="number"
            name="qty"
            min="1"
            max="{{ $product->stock }}"
            value="1"
            class="w-full mb-3 border border-orange-200 rounded-xl px-3 py-2 text-center font-bold">

        <button type="submit"
            class="w-full bg-white border border-orange-500 text-orange-500 hover:bg-orange-50 py-3 rounded-2xl font-bold transition">
            + Keranjang
        </button>
    </form>

    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf

        <button type="submit"
            class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-2xl font-bold transition">
            🛒 Pesan
        </button>
    </form>

</div>
                </div>

            </div>

            @endforeach

        </div>

    </div>

    <!-- ========================= -->
    <!-- FOOTER -->
    <!-- ========================= -->

    <div class="bg-white border-t">

        <div class="max-w-7xl mx-auto px-6 py-10 text-center">

            <h2 class="text-3xl font-black text-orange-500">
                 Miener Bengkulu
            </h2>

            <p class="text-gray-400 mt-3">
                Mie modern, enak, dan pedas
            </p>

        </div>

    </div>

</div>

@if ($cartCount > 0)
    <div class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-5xl">
        <a href="{{ route('cart.index') }}"
            class="flex items-center justify-between bg-red-600 text-white px-8 py-5 rounded-3xl shadow-2xl hover:bg-red-700 transition">

            <div>
                <p class="text-lg font-bold">
                    {{ $cartCount }} produk
                </p>

                <p class="text-3xl font-black">
                    Rp {{ number_format($cartTotal, 0, ',', '.') }}
                </p>
            </div>

            <div class="w-14 h-14 rounded-full border-4 border-white/40 flex items-center justify-center text-3xl font-black">
                →
            </div>

        </a>
    </div>
@endif
@endsection