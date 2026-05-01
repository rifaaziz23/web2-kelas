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
        Schema::create('produk_buku', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk', 128);
            $table->decimal('harga', 8, 2);
            $table->integer('stok');
            $table->text('deskripsi');
            $table->timestamps();
            $table->foreignId('kategori_id')->constrained('kategori')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_buku');
        Schema::dropIfExists('kategori');
    }
};
