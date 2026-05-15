<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
  public function add(Product $product)
{
    $qty = request()->input('qty', 1);

    if ($qty < 1) {
        $qty = 1;
    }

    $cart = session()->get('cart', []);

    if ($product->stock <= 0) {
        return back()->with('error', 'Stok menu sedang habis.');
    }

    if (isset($cart[$product->id])) {
        if (($cart[$product->id]['qty'] + $qty) > $product->stock) {
            return back()->with('error', 'Jumlah pesanan melebihi stok yang tersedia.');
        }

        $cart[$product->id]['qty'] += $qty;
    } else {
        if ($qty > $product->stock) {
            return back()->with('error', 'Jumlah pesanan melebihi stok yang tersedia.');
        }

        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->sell_price,
            'image' => $product->image,
            'qty' => $qty,
        ];
    }

    session()->put('cart', $cart);

    if (request()->has('stay')) {
        return back()->with('success', 'Menu berhasil masuk ke keranjang.');
    }

    return redirect()->route('cart.index')
        ->with('success', 'Menu berhasil masuk ke keranjang.');
}

    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'qty' => 'required|integer|min:1|max:' . $product->stock
        ], [
            'qty.required' => 'Jumlah pesanan wajib diisi.',
            'qty.integer' => 'Jumlah pesanan harus berupa angka.',
            'qty.min' => 'Jumlah pesanan minimal 1.',
            'qty.max' => 'Jumlah pesanan melebihi stok yang tersedia.',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] = $request->qty;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah pesanan diperbarui.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Menu dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        // CEK ULANG STOK SEBELUM CHECKOUT
        foreach ($cart as $item) {
            $product = Product::find($item['id']);

            if (!$product) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak ditemukan.');
            }

            if ($item['qty'] > $product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Jumlah pesanan ' . $item['name'] . ' melebihi stok tersedia.');
            }
        }

        return view('checkout.index', compact('cart'));
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|string',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        // CEK ULANG STOK SEBELUM PESANAN DIBUAT
        foreach ($cart as $item) {
            $product = Product::find($item['id']);

            if (!$product) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak ditemukan.');
            }

            if ($item['qty'] > $product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Jumlah pesanan ' . $item['name'] . ' melebihi stok tersedia.');
            }
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'note' => $request->note,
            'payment_method' => $request->payment_method,
            'total' => $total,
            'payment_status' => 'menunggu_konfirmasi',
            'items' => $cart,
        ]);

        session()->forget('payment_processed');

        session()->put('order_id', $order->id);

        return redirect()->route('payment.confirmation');
    }

    public function payment()
    {
        $orderId = session()->get('order_id');

        if (!$orderId) {
            return redirect()->route('cart.index');
        }

        $order = Order::find($orderId);

        if (!$order) {
            return redirect()->route('cart.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $cart = $order->items;

        return view('payment.confirmation', compact('cart', 'order'));
    }

    public function processPayment()
    {
        $orderId = session()->get('order_id');

        if (!$orderId) {
            return redirect()->route('cart.index');
        }

        $order = Order::find($orderId);

        if (!$order) {
            return redirect()->route('cart.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $order->update([
            'payment_status' => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('payment.confirmation')
            ->with('success', 'Pesanan berhasil dibuat. Pembayaran sedang menunggu konfirmasi owner.');
    }
}