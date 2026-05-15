<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required','exists:categories,id'],
            'toping' => ['nullable','string','max:255'],

            // NAMA PRODUK HANYA HURUF DAN SPASI
            'name' => ['required','string','max:255','regex:/^[A-Za-z\s]+$/'],

            // HARGA HANYA ANGKA
            'sell_price' => ['required','numeric','min:0'],

            'stock' => ['required','integer','min:0'],

            // FOTO PRODUK
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',

            'name.required' => 'Nama produk wajib diisi.',
            'name.regex' => 'Nama produk hanya boleh berisi huruf dan spasi.',

            'sell_price.required' => 'Harga produk wajib diisi.',
            'sell_price.numeric' => 'Harga produk hanya boleh berisi angka.',
            'sell_price.min' => 'Harga produk tidak boleh kurang dari 0.',

            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok hanya boleh berisi angka bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',

            // FOTO PRODUK
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, atau png.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}