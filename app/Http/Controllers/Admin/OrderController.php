<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua order
     */
    public function index()
    {
        $orders = Order::with('user', 'payment')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail order
     */
    public function show(Order $order)
    {
        $orderItems = $order->items()->with('product')->get();
        $payment = $order->payment;

        return view('admin.orders.show', compact('order', 'orderItems', 'payment'));
    }

    /**
     * Update status order
     */
    public function updateStatus(Order $order, $status)
    {
        $validStatuses = ['pending', 'paid', 'shipped', 'delivered', 'cancelled'];

        if (!in_array($status, $validStatuses)) {
            return back()->with('error', 'Status tidak valid!');
        }

        $order->update(['status' => $status]);

        // Update timestamp berdasarkan status
        if ($status === 'shipped') {
            $order->update(['shipped_at' => now()]);
        } elseif ($status === 'delivered') {
            $order->update(['delivered_at' => now()]);
        }

        return back()->with('success', 'Status order berhasil diupdate!');
    }
}
