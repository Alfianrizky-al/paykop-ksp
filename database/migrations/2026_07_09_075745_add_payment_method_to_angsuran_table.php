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
        Schema::table('angsuran', function (Blueprint $table) {

            // Metode pembayaran
            $table->enum('metode_pembayaran', [
                'Tunai',
                'Transfer'
            ])->default('Tunai')->after('status');

            // Nomor referensi transfer
            $table->string('nomor_referensi')
                ->nullable()
                ->after('metode_pembayaran');

            // Path file bukti transfer
            $table->string('bukti_transfer')
                ->nullable()
                ->after('nomor_referensi');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('angsuran', function (Blueprint $table) {

            $table->dropColumn([
                'metode_pembayaran',
                'nomor_referensi',
                'bukti_transfer',
            ]);

        });
    }
};