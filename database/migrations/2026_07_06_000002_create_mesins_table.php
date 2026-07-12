<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesins', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('nama_mesin');
            $table->string('jenis');
            $table->integer('kapasitas'); // In Kg
            $table->string('lokasi');
            $table->enum('status', ['Aktif', 'Maintenance', 'Rusak'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesins');
    }
};
