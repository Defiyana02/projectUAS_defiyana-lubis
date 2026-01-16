<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('shop_tables', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('ingredients')->nullable(); 
            $table->decimal('base_price', 12, 2); 
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Contoh: "Matte - 01 Red"
            $table->string('sku')->unique(); // Kode unik stok
            $table->integer('stock')->default(0);
            $table->decimal('price_adjustment', 12, 2)->default(0); // Kalau warna tertentu lebih mahal
            $table->string('image')->nullable(); // Foto spesifik varian
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->date('order_date');

            // HAPUS atau KOMENTARI baris ini:
            // $table->string('customer_name'); 

            // GANTI DENGAN INI (Relasi ke tabel customers):
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');

            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('total_price', 15, 2);
            $table->string('status')->default('Pending');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_variant_id')->constrained('product_variants'); // Link ke varian, bukan produk induk
            $table->integer('quantity');
            $table->decimal('price', 12, 2); // Harga saat transaksi terjadi (agar history aman)
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_tables');
    }
};
