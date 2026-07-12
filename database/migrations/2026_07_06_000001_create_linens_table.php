<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('linens', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('nama_linen');
            $table->string('kategori');
            $table->integer('stok')->default(0);
            $table->enum('status', ['Bersih', 'Kotor', 'Diproses', 'Rusak'])->default('Bersih');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('linens');
    }
};
