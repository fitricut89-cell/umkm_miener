@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')

<div class="min-h-screen bg-[#fff7f1] py-10">
    <div class="max-w-5xl mx-auto px-6">

        <h1 class="text-4xl font-black text-slate-900 mb-8">
            Konfirmasi Pembayaran
        </h1>

        @php
            $total = 0;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- RINGKASAN -->
            <div class="bg-white rounded-3xl shadow p-8">

                <h2 class="text-2xl font-black mb-5">
                    Ringkasan Pesanan
                </h2>

                @foreach ($cart as $item)

                    @php
                        $subtotal = $item['price'] * $item['qty'];
                        $total += $subtotal;
                    @endphp

                    <div class="flex justify-between border-b py-3">

                        <span>
                            {{ $item['name'] }} x{{ $item['qty'] }}
                        </span>

                        <span class="font-bold">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>

                    </div>

                @endforeach

                <div class="mt-6">

                    <p class="text-slate-500">
                        Total Bayar
                    </p>

                    <p class="text-4xl font-black text-red-500">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </p>

                </div>

            </div>

            <!-- DATA CUSTOMER -->
            <div class="bg-white rounded-3xl shadow p-8">

                <h2 class="text-2xl font-black mb-5">
                    Data Pemesan
                </h2>

                <div class="space-y-3 text-slate-700">

                    <p>
                        <b>Nama:</b>
                        {{ $order->customer_name }}
                    </p>

                    <p>
                        <b>No WA:</b>
                        {{ $order->phone }}
                    </p>

                    <p>
                        <b>Alamat:</b>
                        {{ $order->address }}
                    </p>

                    <p>
                        <b>Catatan:</b>
                        {{ $order->note ?? '-' }}
                    </p>

                    <p>
                        <b>Pembayaran:</b>
                        {{ $order->payment_method }}
                    </p>

                </div>

                <!-- TRANSFER DANA -->
                @if ($order->payment_method == 'Transfer DANA')

                    <!-- SUDAH DIKONFIRMASI OWNER -->
                    @if ($order->payment_status == 'berhasil')

                        <div class="mt-8 bg-green-50 border border-green-200 rounded-2xl p-6 text-center">

                            <div class="text-6xl mb-4">
                                ✅
                            </div>

                            <p class="font-black text-green-700 text-3xl">
                                Pembayaran Berhasil
                            </p>

                            <p class="text-green-700 mt-4 text-lg">
                                Pembayaran sudah dikonfirmasi oleh owner MIENER.
                            </p>

                            <p class="text-slate-500 mt-2">
                                Pesanan sedang diproses 🍜
                            </p>

                        </div>

                    @else

                        <!-- QR DANA -->
                        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-2xl p-5">

                            <p class="font-bold text-blue-700 text-lg">
                                Pembayaran via DANA
                            </p>

                            <div class="mt-4 space-y-2 text-slate-700">

                                <p>
                                    <b>Nomor DANA:</b>
                                    085367150349
                                </p>

                                <p>
                                    <b>Atas Nama:</b>
                                    MIENER UNIB
                                </p>

                            </div>

                            <div class="mt-6 bg-white rounded-2xl p-5 text-center border border-blue-100">

                                <p class="font-bold text-slate-800 mb-3">
                                    Scan QR Pembayaran
                                </p>

                                <div class="flex justify-center">

                                    <div class="bg-white p-4 rounded-2xl shadow border">

                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=MIENER-UNIB-DEMO-PAYMENT"
                                            alt="QR Demo MIENER UNIB"
                                            class="w-56 h-56">

                                    </div>

                                </div>

                                <div class="mt-4 space-y-1">

                                    <p class="font-bold text-blue-700 text-lg">
                                        DANA - MIENER UNIB
                                    </p>

                                    <p class="text-slate-700">
                                        085367150349
                                    </p>

                                    <p class="text-sm text-slate-500">
                                        *Demo pembayaran untuk tampilan aplikasi
                                    </p>

                                </div>

                            </div>

                            <p class="text-sm text-blue-700 mt-4">
                                Silakan transfer sesuai total pembayaran.
                            </p>

                            <!-- MENUNGGU -->
                            <div class="mt-5 bg-yellow-50 border border-yellow-200 rounded-2xl p-4">

                                <p class="font-bold text-yellow-700">
                                    Menunggu Verifikasi Pembayaran
                                </p>

                                <p class="text-sm text-yellow-700 mt-2">
                                    Setelah melakukan pembayaran, silakan tunggu owner memverifikasi pembayaran Anda.
                                </p>

                            </div>

                        </div>

                    @endif

                @else

                    <!-- COD -->
                    <div class="mt-8 bg-green-50 border border-green-200 rounded-2xl p-5">

                        <p class="font-bold text-green-700">
                            Pesanan berhasil dikonfirmasi.
                        </p>

                        <p class="text-sm text-green-700 mt-2">
                            Pembayaran dilakukan menggunakan metode Bayar di Tempat.
                            Silakan tunggu pesanan diproses oleh pihak MIENER.
                        </p>

                    </div>

                @endif

                <!-- BUTTON -->
                <div class="mt-6 flex flex-col sm:flex-row gap-3">

                    <a href="{{ route('customer.dashboard') }}"
                        class="text-center bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-full font-black">

                        Kembali ke Dashboard

                    </a>

                    <a href="{{ route('katalog.index') }}"
                        class="text-center border border-red-300 text-red-500 hover:bg-red-50 px-6 py-3 rounded-full font-black">

                        Lihat Menu Lagi

                    </a>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection