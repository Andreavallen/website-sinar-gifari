<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    // Relasi: Cart belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Cart punya banyak CartItems
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    // Helper untuk hitung total harga
    public function getTotal()
    {
        return $this->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
    }

    // Helper untuk hitung jumlah item
    public function getItemCount()
    {
        return $this->items->sum('quantity');
    }
}
