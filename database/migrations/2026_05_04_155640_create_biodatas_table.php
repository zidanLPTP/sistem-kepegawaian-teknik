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
        Schema::create('biodata', function (Blueprint $table) {
            $table->id('id_biodata');
            $table->unsignedBigInteger('id_pengguna');
            $table->string('nip', 50)->unique()->nullable();
            $table->string('nidn', 50)->unique()->nullable();
            $table->string('nama_lengkap', 100);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->date('tanggal_lahir');
            $table->string('nomor_telepon', 20);
            $table->string('nomor_telepon_darurat', 20)->nullable();
            $table->string('jurusan', 50)->nullable();
            $table->string('program_studi', 50)->nullable();

            // Foreign Key
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biodatas');
    }
};
