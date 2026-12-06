<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'specifications',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'specifications' => 'json', // Cast JSON untuk specifications
    ];

    // Relasi: Produk belongs to Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Produk punya banyak CartItems
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // Relasi: Produk punya banyak OrderItems
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
