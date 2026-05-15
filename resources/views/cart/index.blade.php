@extends('layouts.app')

@section('title', 'Keranjang Pesanan')

@section('content')

<div class="min-h-screen bg-[#fff7f1] py-10">
    <div class="max-w-5xl mx-auto px-6">

        <h1 class="text-4xl font-black text-slate-900 mb-8">
            Keranjang Pesanan
        </h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (empty($cart))
            <div class="bg-white rounded-3xl p-10 text-center shadow">
                <p class="text-slate-500 mb-6">Keranjang masih kosong.</p>
                <a href="{{ route('customer.dashboard') }}"
                    class="bg-red-500 text-white px-6 py-3 rounded-full font-bold">
                    Lihat Menu
                </a>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow overflow-hidden">
                @php $total = 0; @endphp

                @foreach ($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['qty'];
                        $total += $subtotal;
                    @endphp

                    <div class="p-6 border-b flex items-center gap-5">

                        @if ($item['image'])
                            <img src="{{ Storage::url($item['image']) }}"
                                class="w-24 h-24 rounded-2xl object-cover">
                        @else
                            <div class="w-24 h-24 rounded-2xl bg-gray-100 flex items-center justify-center">
                                No Image
                            </div>
                        @endif

                        <div class="flex-1">
                            <h2 class="font-black text-xl text-slate-900">
                                {{ $item['name'] }}
                            </h2>

                            <p class="text-red-500 font-bold mt-1">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </p>
                        </div>

                        <form action="{{ route('cart.update', $item['id']) }}" method="POST"
                            class="flex items-center gap-2">
                            @csrf
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                class="w-20 border rounded-xl px-3 py-2 text-center">

                            <button class="bg-indigo-500 text-white px-4 py-2 rounded-xl">
                                Update
                            </button>
                        </form>

                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-100 text-red-600 px-4 py-2 rounded-xl font-bold">
                                Hapus
                            </button>
                        </form>

                        <div class="w-32 text-right font-black text-slate-900">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <div class="p-6 flex justify-between items-center">
                    <div>
                        <p class="text-slate-500">Total Pesanan</p>
                        <p class="text-3xl font-black text-red-500">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </p>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-full font-black">
                        Lanjut Konfirmasi
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection