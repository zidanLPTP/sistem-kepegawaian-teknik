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
        Schema::create('pengajuan_jabatan_fungsional', function (Blueprint $table) {
            $table->id('id_jabatan_fungsional');
            $table->unsignedBigInteger('id_pengguna');
            $table->string('nama_jabatan', 50);
            $table->date('terhitung_mulai_tanggal');
            $table->text('berkas_pendukung_surat_keputusan');
            $table->enum('status_verifikasi', ['Draf', 'Diajukan', 'Diverifikasi_Operator', 'Disetujui_Pimpinan', 'Ditolak'])->default('Draf');
            $table->text('catatan_operator')->nullable();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_jabatan_fungsionals');
    }
};
