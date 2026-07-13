<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pegawai_id')
                  ->constrained('pegawai');

            $table->string('bulan');

            $table->integer('total_anggota');
            $table->decimal('total_pinjaman', 15, 2);

            $table->float('achievement');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performa');
    }
};