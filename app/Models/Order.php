<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'shipping_address',
        'phone_number',
        'notes',
        'paid_at',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // Relasi: Order belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Order punya banyak OrderItems
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi: Order punya satu Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Helper untuk cek apakah order sudah dibayar
    public function isPaid()
    {
        return $this->status !== 'pending' && $this->paid_at !== null;
    }

    // Helper untuk generate nomor order unik
    public static function generateOrderNumber()
    {
        return 'ORD-' . date('Ymd') . '-' . str_pad(self::whereDate('created_at', today())->count() + 1, 5, '0', STR_PAD_LEFT);
    }
}
