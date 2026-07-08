<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('riwayat_verifikasi', function (Blueprint $table) {
            $table->id('id_verifikasi');
            $table->unsignedBigInteger('id_pengguna_operator');
            $table->string('nama_tabel_referensi', 50);
            $table->unsignedBigInteger('id_data_referensi');
            $table->string('status_sebelumnya', 50)->nullable();
            $table->string('status_baru', 50);
            $table->dateTime('tanggal_verifikasi')->useCurrent(); // Pengganti DEFAULT CURRENT_TIMESTAMP
            $table->text('catatan_tindakan')->nullable();

            $table->foreign('id_pengguna_operator')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_verifikasis');
    }
};
