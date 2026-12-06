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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Relasi dengan kategori
            $table->string('name'); // Nama produk
            $table->string('slug')->unique(); // URL-friendly name
            $table->text('description'); // Deskripsi produk
            $table->decimal('price', 12, 2); // Harga produk
            $table->integer('stock')->default(0); // Stok produk
            $table->string('image')->nullable(); // Gambar produk
            $table->text('specifications')->nullable(); // Spesifikasi (JSON)
            $table->boolean('is_active')->default(true); // Status produk
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
