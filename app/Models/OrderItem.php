<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relasi: OrderItem belongs to Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: OrderItem belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Helper untuk hitung subtotal
    public function getSubtotal()
    {
        return $this->price * $this->quantity;
    }
}
