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
        Schema::table('table_buku', function (Blueprint $table) {
            $table->integer('harga')->after('judul');
            $table->integer('stok')->after('harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_buku', function (Blueprint $table) {
            $table->dropColumn('harga');
            $table->dropColumn('stok');
        });
    }
};
