<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('kode_batch')->unique();
            $table->string('asal_ruangan');
            $table->integer('jumlah_linen');
            $table->enum('status', ['Menunggu', 'Pencucian', 'Pengeringan', 'Penyetrikaan', 'Selesai'])->default('Menunggu');
            $table->integer('progress')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->foreignId('mesin_id')->nullable()->constrained('mesins')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
