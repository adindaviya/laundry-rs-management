<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_items', function (Blueprint $table) {
            $table->id();
            $table->string('nama_item');
            $table->string('kategori');
            $table->integer('stok_saat_ini')->default(0);
            $table->integer('minimum_stok')->default(0);
            $table->integer('maksimum_stok')->default(100);
            $table->string('satuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_items');
    }
};
