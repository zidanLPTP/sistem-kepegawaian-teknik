<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id('id_log');
            $table->unsignedBigInteger('id_pengguna')->nullable(); // Siapa yang melakukan, nullable jika sistem
            $table->string('tindakan'); // CREATE, UPDATE, DELETE, LOGIN, APPROVE
            $table->text('deskripsi'); // Penjelasan aksi
            $table->string('ip_address')->nullable();
            $table->timestamps();

            // Foreign key (opsional, cascade set null jika akun dihapus agar log tetap utuh)
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
