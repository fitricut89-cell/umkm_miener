@extends('layouts.app')

@section('title', 'Pesanan Customer')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-4xl font-black text-slate-900">
                Pesanan Customer
            </h1>

            <p class="text-slate-500 mt-2">
                Kelola pesanan dan konfirmasi pembayaran customer
            </p>
        </div>

    </div>

    <!-- SUCCESS -->
    @if (session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl mb-6">
            {{ session('success') }}
        </div>

    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-5 text-left font-black text-slate-700">
                            Customer
                        </th>

                        <th class="p-5 text-left font-black text-slate-700">
                            Pembayaran
                        </th>

                        <th class="p-5 text-left font-black text-slate-700">
                            Total
                        </th>

                        <th class="p-5 text-left font-black text-slate-700">
                            Status
                        </th>

                        <th class="p-5 text-center font-black text-slate-700">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($orders as $order)

                        <tr class="border-t hover:bg-slate-50 transition">

                            <!-- CUSTOMER -->
                            <td class="p-5">

                                <p class="font-black text-slate-800">
                                    {{ $order->customer_name }}
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $order->phone }}
                                </p>

                            </td>

                            <!-- PAYMENT -->
                            <td class="p-5">

                                <span class="font-bold text-slate-700">
                                    {{ $order->payment_method }}
                                </span>

                            </td>

                            <!-- TOTAL -->
                            <td class="p-5">

                                <span class="font-black text-red-500">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>

                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-4">

    @if ($order->payment_status == 'berhasil')
        <span class="bg-green-100 text-green-600 px-4 py-1 rounded-full text-sm font-bold">
            Berhasil
        </span>

    @elseif ($order->payment_status == 'menunggu')
        <span class="bg-yellow-100 text-yellow-600 px-4 py-1 rounded-full text-sm font-bold">
            Menunggu
        </span>

    @elseif ($order->payment_status == 'dibatalkan')
        <span class="bg-red-100 text-red-600 px-4 py-1 rounded-full text-sm font-bold">
            Dibatalkan
        </span>

    @endif

</td>

                            <!-- ACTION -->
                            <td class="p-5">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- DETAIL -->
                                    <a href="{{ route('owner.orders.show', $order) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl font-bold transition">

                                        Detail

                                    </a>

                                    <!-- CONFIRM -->
                                    @if ($order->payment_status != 'berhasil')

                                        <form action="{{ route('owner.orders.confirm', $order) }}"
                                            method="POST">

                                            @csrf

                                            <button type="submit"
                                                onclick="return confirm('Konfirmasi pembayaran customer ini?')"
                                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl font-bold transition">

                                                Konfirmasi

                                            </button>

                                        </form>

                                        <form action="{{ route('owner.orders.cancel', $order) }}" method="POST"
    onsubmit="return confirm('Batalkan pesanan ini?')">
    @csrf
    @method('PUT')

    <button type="submit"
        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl font-bold transition">
        ✕
    </button>
</form>

                                    @else

                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-xl font-black">
                                            Selesai
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center py-10 text-slate-500 font-medium">

                                Belum ada pesanan customer.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection