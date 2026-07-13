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
        Schema::create('simpanan', function (Blueprint $table) {
            $table->id();

            // ================= RELASI =================
            $table->foreignId('anggota_id')
                ->constrained('anggota')
                ->cascadeOnDelete();

            // ================= NILAI SIMPANAN =================
            $table->decimal('simpanan_pokok', 15, 2)->default(0);
            $table->decimal('simpanan_wajib', 15, 2)->default(0);
            $table->decimal('simpanan_wajib_kredit', 15, 2)->default(0);

            // ================= TIMESTAMP =================
            $table->timestamps();

            // ================= INDEX =================
            $table->index('anggota_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simpanan');
    }
};