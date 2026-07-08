<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    public function up(): void
    {
        schema::create("pegawais", function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string("nama");
            $table->string("jabatan");
            $table->date('tanggal_masuk');
            $table->timestamps();
        });
    }
}
