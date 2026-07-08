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
        Schema::table('pengajuan_jabatan_fungsional', function (Blueprint $table) {
            $table->text('berkas_pendukung_surat_keputusan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_jabatan_fungsional', function (Blueprint $table) {
            $table->string('berkas_pendukung_surat_keputusan', 200)->change();
        });
    }
};
