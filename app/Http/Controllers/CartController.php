<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang
     */
    public function index()
    {
        $user = Auth::user();
        $cart = $user->cart ?? Cart::create(['user_id' => $user->id]);
        $cartItems = $cart->items()->with('product')->get();

        return view('cart.index', compact('cartItems', 'cart'));
    }

    /**
     * Menambah produk ke keranjang
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
        ]);

        $user = Auth::user();
        $cart = $user->cart ?? Cart::create(['user_id' => $user->id]);

        // Cek apakah produk sudah ada di cart
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            // Update quantity jika sudah ada
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Stok tidak cukup!');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Buat cart item baru
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update quantity item di keranjang
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cartItem->product->stock,
        ]);

        if ($request->quantity == 0) {
            $cartItem->delete();
            return back()->with('success', 'Produk dihapus dari keranjang!');
        }

        $cartItem->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    /**
     * Menghapus item dari keranjang
     */
    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        return back()->with('success', 'Produk dihapus dari keranjang!');
    }

    /**
     * Kosongkan semua isi keranjang
     */
    public function clear()
    {
        Auth::user()->cart?->items()->delete();
        return back()->with('success', 'Keranjang berhasil dikosongkan!');
    }
}
