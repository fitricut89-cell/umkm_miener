@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan')

@section('content')

<div class="min-h-screen bg-[#fff7f1] py-10">
    <div class="max-w-4xl mx-auto px-6">

        <h1 class="text-4xl font-black text-slate-900 mb-8">
            Konfirmasi Pesanan
        </h1>

        <form action="{{ route('checkout.confirm') }}" method="POST"
            class="bg-white rounded-3xl shadow p-8 space-y-6">
            @csrf

            <div>
                <label class="font-bold text-slate-700">
                    Nama Pemesan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="customer_name" value="{{ old('customer_name', Auth::user()->name) }}"
                    class="w-full mt-2 border rounded-2xl px-5 py-4" required>

                @error('customer_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-bold text-slate-700">
                    Nomor WhatsApp <span class="text-red-500">*</span>
                </label>
                <input type="text" name="phone"
                    value="{{ old('phone') }}"
                    class="w-full mt-2 border rounded-2xl px-5 py-4"
                    placeholder="Contoh: 08123456789" required>

                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-bold text-slate-700">
                    Alamat / Catatan Lokasi <span class="text-red-500">*</span>
                </label>
                <textarea name="address"
                    class="w-full mt-2 border rounded-2xl px-5 py-4"
                    rows="3"
                    placeholder="Isi alamat atau catatan lokasi pengantaran" required>{{ old('address') }}</textarea>

                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-bold text-slate-700">
                    Catatan Pesanan
                </label>
                <textarea name="note"
                    class="w-full mt-2 border rounded-2xl px-5 py-4"
                    rows="3"
                    placeholder="Opsional, contoh: tidak pedas, tambah topping, dll">{{ old('note') }}</textarea>

                @error('note')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-bold text-slate-700">
                    Metode Pembayaran <span class="text-red-500">*</span>
                </label>
                <select name="payment_method"
    class="w-full mt-2 border rounded-2xl px-5 py-4" required>

    <option value="">Pilih metode pembayaran</option>

    <option value="Bayar di Tempat"
        {{ old('payment_method') == 'Bayar di Tempat' ? 'selected' : '' }}>
        Bayar di Tempat
    </option>

    <option value="Transfer DANA"
        {{ old('payment_method') == 'Transfer DANA' ? 'selected' : '' }}>
        Transfer DANA
    </option>

</select>

                @error('payment_method')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-red-500 hover:bg-red-600 text-white py-4 rounded-full font-black">
                Lanjut Konfirmasi Pembayaran
            </button>

        </form>

    </div>
</div>

@endsection