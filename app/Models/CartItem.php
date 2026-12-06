<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    // Relasi: CartItem belongs to Cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // Relasi: CartItem belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Helper untuk hitung subtotal item
    public function getSubtotal()
    {
        return $this->product->price * $this->quantity;
    }
}
