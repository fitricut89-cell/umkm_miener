@extends('layouts.app')

@section('title', 'Miener Dashboard')

@section('content')

<div class="min-h-screen bg-white overflow-hidden rounded-[2rem]">

    

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 bg-white border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <!-- LOGO -->
            <div>
                <h1 class="text-4xl font-black tracking-tight bg-gradient-to-r from-red-500 via-orange-400 to-pink-500 bg-clip-text text-transparent">
                    Miener
                </h1>

                <p class="text-slate-500 text-sm mt-1">
                    UMKM Kuliner Pedas Bengkulu
                </p>
            </div>

            <!-- MENU -->
            <div class="hidden lg:flex items-center gap-10 text-slate-700 font-bold">
                <a href="{{ route('customer.dashboard') }}"
                    class="text-red-500 transition duration-300">
                    Home
                </a>

                <a href="{{ route('katalog.index') }}"
                    class="hover:text-red-500 transition duration-300">
                    Katalog Menu
                </a>
            </div>

            <!-- BUTTON -->
            <a href="{{ route('cart.index') }}"
               class="bg-gradient-to-r from-red-500 via-orange-400 to-pink-500 text-white px-7 py-3 rounded-2xl font-black shadow-[0_20px_50px_rgba(255,0,80,0.25)] hover:scale-105 transition duration-300">
                🛒 Keranjang
            </a>

        </div>
    </nav>

    <!-- HERO -->
    <section id="hero" class="max-w-7xl mx-auto px-6 pt-20 pb-32">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

            <!-- LEFT -->
            <div>
                <div class="inline-flex items-center gap-3 bg-red-50 border border-red-100 px-6 py-3 rounded-full mb-10">
                    <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>

                    <p class="text-red-500 font-black uppercase tracking-[0.25em] text-sm">
                        Welcome To Miener
                    </p>
                </div>

                <h1 class="text-6xl lg:text-8xl font-black leading-[0.95] text-slate-900">
                    Mie Pedas
                    <span class="bg-gradient-to-r from-red-500 via-orange-400 to-pink-500 bg-clip-text text-transparent">
                        Modern
                    </span>
                </h1>

                <p class="mt-10 text-xl text-slate-600 leading-relaxed max-w-2xl">
                    Halo!! Sobat Mieners Selamat datang di website resmi Miener Bengkulu,
                    UMKM kuliner mie pedas modern asal Bengkulu yang terkenal dengan level pedas unik,
                    harga terjangkau, dan konsep kekinian.
                </p>

                <!-- BUTTON -->
                <div class="flex flex-wrap gap-5 mt-12">
                    <a href="{{ route('katalog.index') }}"
                       class="bg-gradient-to-r from-red-500 to-pink-500 text-white px-10 py-4 rounded-2xl font-black shadow-[0_20px_50px_rgba(255,0,80,0.25)] hover:scale-105 transition duration-300">
                        Pesan Sekarang
                    </a>

                    <a href="#about"
                       class="bg-white border border-slate-200 text-slate-700 px-10 py-4 rounded-2xl font-black shadow-xl hover:bg-slate-50 transition duration-300">
                        Tentang Kami
                    </a>
                </div>

                <!-- STATS -->
                <div class="grid grid-cols-3 gap-6 mt-16">
                    <div class="bg-white rounded-[2rem] p-7 shadow-xl">
                        <h2 class="text-4xl font-black text-red-500">
                            100+
                        </h2>

                        <p class="text-slate-500 mt-2">
                            Pelanggan
                        </p>
                    </div>

                    <div class="bg-white rounded-[2rem] p-7 shadow-xl">
                        <h2 class="text-4xl font-black text-orange-500">
                            10+
                        </h2>

                        <p class="text-slate-500 mt-2">
                            Menu
                        </p>
                    </div>

                    <div class="bg-white rounded-[2rem] p-7 shadow-xl">
                        <h2 class="text-4xl font-black text-pink-500">
                            2
                        </h2>

                        <p class="text-slate-500 mt-2">
                            Cabang
                        </p>
                    </div>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="relative">
                <div class="absolute -inset-8 bg-gradient-to-r from-red-300 to-orange-300 opacity-20 blur-3xl rounded-full"></div>

                <div class="relative overflow-hidden rounded-[3rem] shadow-[0_40px_100px_rgba(0,0,0,0.15)]">
                    <img
                        src="/images/jahanam.png"
                        class="w-full h-[780px] object-cover hover:scale-105 transition duration-700"
                        alt="Miener">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                    <!-- FLOATING CARD -->
                    <div class="absolute top-10 left-10 bg-white/80 backdrop-blur-xl rounded-3xl px-7 py-6 shadow-2xl">
                        <p class="uppercase tracking-[0.3em] text-xs font-black text-slate-500">
                            Best Seller
                        </p>

                        <h3 class="text-3xl font-black text-slate-900 mt-3">
                            Mie Jahanam
                        </h3>

                        <p class="text-red-500 font-bold mt-2">
                            Level Pedas Favorit
                        </p>
                    </div>

                    <!-- BOTTOM -->
                    <div class="absolute bottom-0 left-0 right-0 p-12 text-white">
                        <p class="uppercase tracking-[0.35em] text-sm text-white/70 font-black">
                            Sensasi Sensasional
                        </p>

                        <h2 class="text-6xl font-black mt-5 leading-tight">
                            Spicy Miener
                            Special
                        </h2>

                        <p class="mt-6 text-lg text-white/90 leading-relaxed max-w-xl">
                            Sensasi mie pedas creamy khas Miener dengan aneka topping topping.
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- ABOUT -->
    <section id="about" class="max-w-7xl mx-auto px-6 py-28">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

            <!-- IMAGE -->
            <div class="relative">
                <div class="absolute -inset-8 bg-orange-300/20 blur-3xl rounded-full"></div>

                <div class="relative overflow-hidden rounded-[3rem] shadow-[0_40px_100px_rgba(0,0,0,0.18)]">
                    <img
                        src="/images/about miener.png"
                        class="w-full h-[750px] object-cover hover:scale-105 transition duration-700"
                        alt="About">
                </div>
            </div>

            <!-- CONTENT -->
            <div>
                <p class="uppercase tracking-[0.35em] text-red-500 font-black">
                    About Miener
                </p>

                <h2 class="text-5xl lg:text-6xl font-black text-slate-900 mt-6 leading-tight">
                    UMKM Mie Pedas Kekinian
                </h2>

                <p class="mt-10 text-lg text-slate-600 leading-relaxed">
                    Miener merupakan UMKM kuliner asal Kota Bengkulu
                    yang didirikan oleh Muhammad Iqbal (Ibeng)
                    sejak 4 Oktober 2018.
                    Miener menghadirkan berbagai menu mie pedas
                    dengan konsep modern dan harga terjangkau.
                </p>

                <div class="grid grid-cols-2 gap-6 mt-12">
                    <div class="bg-white rounded-[2rem] p-8 shadow-xl">
                        <div class="text-5xl">
                            🍜
                        </div>

                        <h3 class="text-2xl font-black mt-5">
                            Menu Variatif
                        </h3>

                        <p class="text-slate-500 mt-4">
                            Berbagai pilihan mie dan topping favorit.
                        </p>
                    </div>

                    <div class="bg-white rounded-[2rem] p-8 shadow-xl">
                        <div class="text-5xl">
                            🔥
                        </div>

                        <h3 class="text-2xl font-black mt-5">
                            Level Pedas
                        </h3>

                        <p class="text-slate-500 mt-4">
                            Level Barzah, Jahanam hingga Saqar.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- PRODUCTS -->
    <section id="produk" class="max-w-7xl mx-auto px-6 py-28">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 mb-16">
            <div>
                <p class="uppercase tracking-[0.35em] text-red-500 font-black">
                    Produk Miener
                </p>

                <h2 class="text-6xl font-black text-slate-900 mt-5">
                    Menu Populer
                </h2>
            </div>
        </div>

        <!-- GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @forelse ($products->take(4) as $product)
                <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-[0_20px_60px_rgba(0,0,0,0.08)] hover:-translate-y-3 transition duration-300 flex flex-col">

                    <!-- IMAGE -->
                    <div class="relative overflow-hidden">
                        <img
                            src="{{ Storage::url($product->image) }}"
                            class="w-full h-80 object-cover group-hover:scale-110 transition duration-700"
                            alt="{{ $product->name }}">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    </div>

                    <!-- CONTENT -->
                    <div class="p-8 flex flex-col flex-1">
                        <p class="uppercase tracking-[0.2em] text-xs font-black text-red-500">
                            {{ $product->category->name ?? 'Menu Miener' }}
                        </p>

                        <h3 class="text-3xl font-black text-slate-900 mt-4">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-4 text-slate-500 leading-relaxed">
                            Menu mie pedas khas Miener dengan cita rasa sempurna dan topping spesial.
                        </p>

                        <div class="mt-auto pt-10 flex items-center justify-between">
                            <div>
    <p class="text-sm text-slate-400">
        Harga
    </p>

    <h2 class="text-3xl font-black text-red-500">
        {{ $product->formatted_sell_price }}
    </h2>

    <p class="mt-2 inline-block bg-orange-100 text-orange-600 text-xs font-bold px-3 py-1 rounded-full">
        Stok {{ $product->stock }}
    </p>
</div>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="bg-gradient-to-r from-red-500 via-orange-400 to-pink-500 text-white px-6 py-4 rounded-2xl font-black shadow-xl hover:scale-105 transition duration-300">
                                    Pesan
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-white rounded-[3rem] p-20 shadow-2xl text-center">
                    <div class="text-8xl">
                        🍜
                    </div>

                    <h3 class="text-5xl font-black text-slate-900 mt-8">
                        Produk Belum Ada
                    </h3>
                </div>
            @endforelse
        </div>
    </section>

    <!-- PROMO -->
    <section id="promo" class="max-w-7xl mx-auto px-6 pb-32">
        <div class="relative overflow-hidden rounded-[4rem] shadow-[0_40px_100px_rgba(255,0,80,0.25)]">
            <div class="absolute inset-0 bg-gradient-to-r from-red-500 via-pink-500 to-orange-400"></div>

            <div class="relative grid grid-cols-1 lg:grid-cols-2 items-center">

                <!-- LEFT -->
                <div class="p-16 text-white">
                    <p class="uppercase tracking-[0.35em] text-white/70 font-black">
                        Promo Hari Ini
                    </p>

                    <h2 class="text-7xl font-black mt-6 leading-tight">
                        Diskon 5%
                    </h2>

                    <p class="mt-8 text-xl text-white/90 leading-relaxed max-w-xl">
                        Dapatkan promo spesial menu favorit Miener
                        dengan harga lebih hemat hari ini.
                    </p>

                    <a href="{{ route('cart.index') }}"
                       class="inline-block mt-10 bg-white text-red-500 px-9 py-4 rounded-2xl font-black shadow-2xl hover:scale-105 transition duration-300">
                        Order Sekarang
                    </a>
                </div>

                <!-- RIGHT -->
                <div class="relative min-h-[650px]">
                    <img
                        src="/images/original.png"
                        class="absolute inset-0 w-full h-full object-cover"
                        alt="Promo">

                    <div class="absolute inset-0 bg-black/20"></div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="footer" class="bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-14">

                <div>
                    <h2 class="text-5xl font-black bg-gradient-to-r from-red-500 to-orange-400 bg-clip-text text-transparent">
                        Miener
                    </h2>

                    <p class="mt-6 text-slate-500 leading-relaxed">
                        UMKM kuliner mie pedas modern khas Bengkulu
                        dengan konsep premium dan kekinian.
                    </p>
                </div>

                <div>
                    <h3 class="text-2xl font-black text-slate-900">
                        Menu
                    </h3>

                    <ul class="space-y-4 mt-6 text-slate-500">
                        <li>Mie Original</li>
                        <li>Mie Barzah</li>
                        <li>Mie Jahanam</li>
                        <li>Mie Saqar</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-2xl font-black text-slate-900">
                        Kontak
                    </h3>

                    <ul class="space-y-4 mt-6 text-slate-500">
                        <li>Sukamerindu, Bengkulu</li>
                        <li>+62 85367150349</li>
                        <li>miener@email.com</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-2xl font-black text-slate-900">
                        Sosial Media
                    </h3>

                    <div class="flex gap-5 mt-6 text-5xl">
                        <span>📱</span>
                    </div>
                </div>

            </div>

            <div class="border-t border-slate-100 mt-16 pt-8 text-center text-slate-400">
                © 2025 Miener. All Rights Reserved.
            </div>
        </div>
    </footer>

</div>

@endsection