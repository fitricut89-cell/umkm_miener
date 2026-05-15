<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();

        return view('owner.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('owner.orders.show', compact('order'));
    }

    public function confirm(Order $order)
    {
        $order->update([
            'payment_status' => 'berhasil'
        ]);

        return redirect()
            ->route('owner.orders.show', $order)
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function cancel(Order $order)
{
    $order->delete();

    return back()->with('success', 'Pesanan berhasil dihapus.');
}
}
