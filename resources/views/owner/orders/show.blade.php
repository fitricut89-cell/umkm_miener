@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-4xl font-black text-slate-900">
                Detail Pesanan
            </h1>

            <p class="text-slate-500 mt-2">
                Detail pesanan customer dan konfirmasi pembayaran
            </p>
        </div>

        <a href="{{ route('owner.orders.index') }}"
            class="border border-slate-300 hover:bg-slate-100 px-5 py-3 rounded-2xl font-bold transition">
            Kembali
        </a>

    </div>

    <!-- SUCCESS -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- DATA CUSTOMER -->
        <div class="bg-white rounded-3xl shadow p-8">

            <h2 class="text-2xl font-black mb-6">
                Data Pemesan
            </h2>

            <div class="space-y-4 text-slate-700">

                <div>
                    <p class="text-sm text-slate-500">
                        Nama Customer
                    </p>

                    <p class="font-bold text-lg">
                        {{ $order->customer_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Nomor WhatsApp
                    </p>

                    <p class="font-bold">
                        {{ $order->phone }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Alamat
                    </p>

                    <p class="font-bold">
                        {{ $order->address }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Catatan
                    </p>

                    <p class="font-bold">
                        {{ $order->note ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Metode Pembayaran
                    </p>

                    <p class="font-bold">
                        {{ $order->payment_method }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500 mb-2">
                        Status Pembayaran
                    </p>

                    @if ($order->payment_status == 'berhasil')

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-black">
                            Pembayaran Berhasil
                        </span>

                    @else

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-black">
                            Menunggu Konfirmasi
                        </span>

                    @endif
                </div>

            </div>

            <!-- BUTTON KONFIRMASI -->
            @if ($order->payment_status != 'berhasil')

                <form action="{{ route('owner.orders.confirm', $order) }}"
                    method="POST"
                    class="mt-8">

                    @csrf

                    <button type="submit"
                        onclick="return confirm('Konfirmasi pembayaran customer ini?')"
                        class="w-full bg-green-500 hover:bg-green-600 text-white py-4 rounded-2xl font-black transition">

                        Konfirmasi Pembayaran

                    </button>

                </form>

            @else

                <div class="mt-8 bg-green-50 border border-green-200 rounded-2xl p-5 text-center">

                    <p class="text-green-700 font-black text-lg">
                        Pembayaran Sudah Dikonfirmasi
                    </p>

                </div>

            @endif

        </div>

        <!-- DETAIL ITEM -->
        <div class="bg-white rounded-3xl shadow p-8">

            <h2 class="text-2xl font-black mb-6">
                Detail Pesanan
            </h2>

            <div class="space-y-4">

                @foreach ($order->items as $item)

                    <div class="flex justify-between items-center border-b pb-4">

                        <div class="flex items-center gap-4">

                            <img src="{{ asset('storage/' . $item['image']) }}"
                                class="w-20 h-20 rounded-2xl object-cover">

                            <div>

                                <p class="font-black text-slate-800">
                                    {{ $item['name'] }}
                                </p>

                                <p class="text-slate-500 text-sm">
                                    Qty: {{ $item['qty'] }}
                                </p>

                                <p class="text-slate-500 text-sm">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>

                            </div>

                        </div>

                        <div class="text-right">

                            <p class="font-black text-red-500 text-lg">
                                Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- TOTAL -->
            <div class="mt-8 flex items-center justify-between">

                <p class="text-slate-500 text-lg">
                    Total Pembayaran
                </p>

                <p class="text-4xl font-black text-red-500">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </p>

            </div>

        </div>

    </div>

</div>

@endsection