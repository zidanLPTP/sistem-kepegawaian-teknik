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
        Schema::table('pengajuan_jabatan_fungsional', function (Blueprint $table) {
            $table->date('terhitung_mulai_tanggal')->nullable()->change();
        });

        Schema::table('pengajuan_pangkat_golongan', function (Blueprint $table) {
            $table->date('terhitung_mulai_tanggal')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_jabatan_fungsional', function (Blueprint $table) {
            $table->date('terhitung_mulai_tanggal')->nullable(false)->change();
        });

        Schema::table('pengajuan_pangkat_golongan', function (Blueprint $table) {
            $table->date('terhitung_mulai_tanggal')->nullable(false)->change();
        });
    }
};
