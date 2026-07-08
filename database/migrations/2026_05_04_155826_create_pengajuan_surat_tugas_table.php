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
        Schema::create('pengajuan_surat_tugas', function (Blueprint $table) {
            $table->id('id_surat_tugas');
            $table->unsignedBigInteger('id_pengguna');
            $table->text('perihal_kegiatan');
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_mulai_pelaksanaan');
            $table->date('tanggal_selesai_pelaksanaan');
            $table->integer('jumlah_lama_hari');
            $table->string('berkas_lampiran_pendukung', 200);
            $table->enum('status_persetujuan', ['Draf', 'Diajukan', 'Diverifikasi_Operator', 'Disetujui_Pimpinan', 'Ditolak'])->default('Draf');
            $table->text('catatan_operator')->nullable();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat_tugas');
    }
};
