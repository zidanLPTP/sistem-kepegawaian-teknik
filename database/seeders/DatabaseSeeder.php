<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memasukkan Master Data Peran
        $roles = [
            ['nama_peran' => 'Dosen'],
            ['nama_peran' => 'Tendik'],
            ['nama_peran' => 'Operator'],
            ['nama_peran' => 'Pimpinan'],
            ['nama_peran' => 'Admin'], // Role baru
        ];
        DB::table('peran')->insert($roles);

        // Memasukkan Data Pengguna 
        $users = [
            [
                'nama_pengguna' => 'YosiaST',
                'kata_sandi' => Hash::make('YosiaST123'),
                'status_akun' => 'Aktif',
            ],
            [
                'nama_pengguna' => 'MaulanaMI',
                'kata_sandi' => Hash::make('MaulanaMI123'),
                'status_akun' => 'Aktif',
            ],
            [
                'nama_pengguna' => 'HabilRS',
                'kata_sandi' => Hash::make('HabilRS123'),
                'status_akun' => 'Aktif',
            ],
            [
                'nama_pengguna' => 'Admin', // Hidden akun, kusus admin doang
                'kata_sandi' => Hash::make('Admin123'),
                'status_akun' => 'Aktif',
            ],
        ];
        DB::table('pengguna')->insert($users);

        // Memasukkan Data Biodata
        $biodatas = [
            [
                'id_pengguna' => 1,
                'nip' => '198001012005011001',
                'nidn' => '0001018001',
                'nama_lengkap' => 'Yosia Sitompul, S.T., M.Kom.',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2005-11-07',
                'nomor_telepon' => '081298765432',
                'nomor_telepon_darurat' => '081234567890',
                'jurusan' => 'Teknik Elektro',
                'program_studi' => 'Teknik Elektro',
            ],
            [
                'id_pengguna' => 2,
                'nip' => '199002022015022002',
                'nidn' => null,
                'nama_lengkap' => 'Maulana Malik Ibrahim, A.Md.',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2005-11-07',
                'nomor_telepon' => '081298765432',
                'nomor_telepon_darurat' => '081234567890',
                'jurusan' => 'Teknik Elektro',
                'program_studi' => 'Teknik Elektro',
            ],
            [
                'id_pengguna' => 3,
                'nip' => '197503032000031003',
                'nidn' => '0003037503',
                'nama_lengkap' => 'Dr. Eng. Habil Rahman Sholeh, S.T., M.T.',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2005-03-03',
                'nomor_telepon' => '081234567890',
                'nomor_telepon_darurat' => '081234567890',
                'jurusan' => 'Teknik Elektro',
                'program_studi' => 'Teknik Elektro',
            ],
            [
                'id_pengguna' => 4,
                'nip' => 'ADMIN-001',
                'nidn' => null,
                'nama_lengkap' => 'Administrator Sistem',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2002-03-01',
                'nomor_telepon' => '080000012012',
                'nomor_telepon_darurat' => '080000012013',
                'jurusan' => '-',
                'program_studi' => '-',
            ],
        ];
        DB::table('biodata')->insert($biodatas);


        // set statusnya langsung 'Disetujui_Pimpinan' agar terbaca sebagai pangkat saat ini.
        $pangkatAwal = [
            [
                'id_pengguna' => 1,
                'nama_pangkat' => 'Penata',
                'golongan_ruang' => 'III/c',
                'terhitung_mulai_tanggal' => '2022-04-01',
                'berkas_pendukung_surat_keputusan' => 'dummy_sk_budi.pdf',
                'status_verifikasi' => 'Disetujui_Pimpinan',
            ],
            [
                'id_pengguna' => 3,
                'nama_pangkat' => 'Pembina',
                'golongan_ruang' => 'IV/a',
                'terhitung_mulai_tanggal' => '2021-10-01',
                'berkas_pendukung_surat_keputusan' => 'dummy_sk_andi.pdf',
                'status_verifikasi' => 'Disetujui_Pimpinan',
            ],
        ];
        DB::table('pengajuan_pangkat_golongan')->insert($pangkatAwal);

        $jabfungAwal = [
            [
                'id_pengguna' => 1, // Dosen Yosia
                'nama_jabatan' => 'Asisten Ahli',
                'terhitung_mulai_tanggal' => '2023-01-01',
                'berkas_pendukung_surat_keputusan' => 'dummy_sk_jabfung_budi.pdf',
                'status_verifikasi' => 'Disetujui_Pimpinan',
            ],
            [
                'id_pengguna' => 3, // Pimpinan Habil
                'nama_jabatan' => 'Lektor Kepala',
                'terhitung_mulai_tanggal' => '2022-05-01',
                'berkas_pendukung_surat_keputusan' => 'dummy_sk_jabfung_andi.pdf',
                'status_verifikasi' => 'Disetujui_Pimpinan',
            ],
        ];
        DB::table('pengajuan_jabatan_fungsional')->insert($jabfungAwal);

        // Menghubungkan Pengguna dengan Perannya (Pivot Table)
        $pivot = [
            ['id_pengguna' => 1, 'id_peran' => 1], // Yosia = Dosen

            // Maulana sebagai Tendik sekaligus Operator
            ['id_pengguna' => 2, 'id_peran' => 2], // Maulana = Tendik
            ['id_pengguna' => 2, 'id_peran' => 3], // Maulana = Operator

            // Habil punya DUA ROLE sekaligus!
            ['id_pengguna' => 3, 'id_peran' => 1], // Habil = Dosen
            ['id_pengguna' => 3, 'id_peran' => 4], // Habil = Pimpinan

            // Admin
            ['id_pengguna' => 4, 'id_peran' => 5], // Admin = Admin
        ];
        DB::table('pengguna_peran')->insert($pivot);
    }
}
