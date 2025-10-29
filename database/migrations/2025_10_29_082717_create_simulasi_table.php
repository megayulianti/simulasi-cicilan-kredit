<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulasi', function (Blueprint $table) {
            $table->id();
            $table->decimal('otr', 15, 2);
            $table->decimal('dp_percent', 5, 2);
            $table->decimal('dp_nominal', 15, 2);
            $table->decimal('pokok_pinjaman', 15, 2);
            $table->integer('tenor');
            $table->decimal('bunga_tahun', 5, 2);
            $table->decimal('angsuran_per_bulan', 15, 2);
            $table->decimal('total_bunga', 15, 2);
            $table->decimal('total_pembayaran', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulasi');
    }
};
