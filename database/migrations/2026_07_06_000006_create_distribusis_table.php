<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribusis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('ruangan');
            $table->foreignId('stok_item_id')->constrained('stok_items')->onDelete('cascade');
            $table->integer('jumlah');
            $table->date('tanggal');
            $table->enum('status', ['Menunggu', 'Dikirim', 'Diterima'])->default('Menunggu');
            $table->enum('status_pengiriman', ['Menunggu Pengiriman', 'Dalam Perjalanan', 'Sudah Diterima'])->default('Menunggu Pengiriman');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribusis');
    }
};
