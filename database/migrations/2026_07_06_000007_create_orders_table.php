<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order')->unique();
            $table->string('ruangan');
            $table->string('linen_type');
            $table->decimal('berat', 8, 2); // weight in kg
            $table->enum('priority', ['High', 'Medium', 'Normal'])->default('Normal');
            $table->enum('status', ['Menunggu', 'Diproses', 'Distribusi', 'Selesai'])->default('Menunggu');
            $table->integer('sla_limit_hours')->default(2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
