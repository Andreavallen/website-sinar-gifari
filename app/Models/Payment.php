<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'status',
        'transaction_id',
        'reference_number',
        'response_data',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'response_data' => 'json', // Cast JSON untuk response data
    ];

    // Relasi: Payment belongs to Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Helper untuk cek apakah pembayaran sudah selesai
    public function isCompleted()
    {
        return $this->status === 'completed';
    }
}
