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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->onDelete('cascade'); // Relasi dengan cart
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // Relasi dengan product
            $table->integer('quantity')->default(1); // Jumlah produk di keranjang
            $table->timestamps();

            // Setiap cart hanya bisa punya 1 item dari produk yang sama
            $table->unique(['cart_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
