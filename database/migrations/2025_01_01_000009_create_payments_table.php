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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade'); // Relasi dengan order
            $table->string('payment_method'); // Metode pembayaran: bank_transfer, e_wallet, credit_card, dll
            $table->decimal('amount', 12, 2); // Jumlah pembayaran
            $table->string('status')->default('pending'); // Status: pending, completed, failed, expired
            $table->string('transaction_id')->nullable(); // ID transaksi dari payment gateway
            $table->string('reference_number')->nullable(); // Nomor referensi pembayaran
            $table->text('response_data')->nullable(); // Response data dari payment gateway (JSON)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
