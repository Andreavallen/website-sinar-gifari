<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi dengan user
            $table->string('order_number')->unique(); // Nomor pesanan unik
            $table->decimal('total_amount', 12, 2); // Total harga
            $table->string('status')->default('pending'); // Status: pending, paid, shipped, delivered, cancelled
            $table->text('shipping_address'); // Alamat pengiriman
            $table->string('phone_number'); // Nomor telepon penerima
            $table->text('notes')->nullable(); // Catatan pesanan
            $table->timestamp('paid_at')->nullable(); // Waktu pembayaran
            $table->timestamp('shipped_at')->nullable(); // Waktu pengiriman
            $table->timestamp('delivered_at')->nullable(); // Waktu diterima
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
