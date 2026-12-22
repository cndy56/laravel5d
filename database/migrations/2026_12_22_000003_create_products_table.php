<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete: kategori/supplier yang masih punya produk tidak bisa dihapus
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('brand');
            $table->unsignedBigInteger('purchase_price'); // harga beli (rupiah)
            $table->unsignedBigInteger('selling_price');  // harga jual (rupiah)
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('minimum_stock')->default(5);
            $table->string('photo')->nullable();
            $table->date('expired_at')->nullable();
            $table->softDeletes(); // produk yang dihapus tetap ada di riwayat transaksi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
