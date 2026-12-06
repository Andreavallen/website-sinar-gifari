<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar order user
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = $user->orders()->orderBy('created_at', 'desc')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail order
     */
    public function show(Order $order)
    {
        // Cek apakah order milik user yang login
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $orderItems = $order->items()->with('product')->get();
        $payment = $order->payment;

        return view('orders.show', compact('order', 'orderItems', 'payment'));
    }

    /**
     * Menampilkan halaman checkout
     */
    public function checkout()
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->items()->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        $cartItems = $cart->items()->with('product')->get();
        $total = $cart->getTotal();

        return view('orders.checkout', compact('cartItems', 'total', 'user'));
    }

    /**
     * Proses checkout dan buat order
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone_number' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->items()->count() == 0) {
            return back()->with('error', 'Keranjang Anda kosong!');
        }

        $cartItems = $cart->items()->with('product')->get();
        $totalAmount = $cart->getTotal();

        // Buat order baru
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'phone_number' => $request->phone_number,
            'notes' => $request->notes,
        ]);

        // Buat order items dari cart items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Update stok produk
            $item->product->decrement('stock', $item->quantity);
        }

        // Buat payment record
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'pending',
            'amount' => $totalAmount,
            'status' => 'pending',
        ]);

        // Kosongkan keranjang
        $cart->items()->delete();

        return redirect()->route('orders.show', $order)->with('success', 'Order berhasil dibuat! Silakan lakukan pembayaran.');
    }

    /**
     * Menampilkan halaman pembayaran
     */
    public function payment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $payment = $order->payment;

        return view('orders.payment', compact('order', 'payment'));
    }

    /**
     * Proses pembayaran (simulasi/integrasi payment gateway)
     */
    public function processPayment(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_method' => 'required|in:bank_transfer,e_wallet,credit_card',
        ]);

        $payment = $order->payment;
        $payment->update([
            'payment_method' => $request->payment_method,
            'status' => 'completed',
            'transaction_id' => uniqid('TXN-'),
            'reference_number' => uniqid('REF-'),
        ]);

        // Update order status
        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    }
}
