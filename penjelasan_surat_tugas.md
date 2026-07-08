# Penjelasan Lengkap Fitur Surat Tugas (Laravel MVC)

Dokumen ini menjelaskan seluruh komponen kode yang berkaitan dengan fitur **Surat Tugas** pada aplikasi Sistem Kepegawaian. Penjelasan ini dirancang agar mudah dipahami, lengkap dengan penjelasan logika kode dan analogi sehari-hari.

---

## 🍳 Analogi Restoran Kue (MVC)
Sebelum masuk ke kode, bayangkan aplikasi Laravel ini bekerja seperti sebuah **Restoran Kue**:
1. **Rute (Route):** **Papan Menu di Depan Restoran.** Mengarahkan pembeli ke koki yang tepat berdasarkan hidangan yang dipesan.
2. **Model:** **Buku Catatan Resep & Kunci Gudang.** Membantu koki mengambil/menyimpan bahan makanan (data) dari gudang (database) dengan aman.
3. **Controller:** **Koki Utama.** Menerima pesanan, memproses bahan makanan, memasak, melakukan pengecekan kualitas, lalu menatanya di piring.
4. **View:** **Piring Saji Cantik.** Kue yang sudah ditata indah dengan hiasan agar pembeli senang saat menyantapnya (tampilan web).

---

## 🗺️ Peta File & Rute
Berikut adalah berkas-berkas yang saling terhubung untuk menjalankan fitur Surat Tugas:

1. 🛣️ **Rute:** [routes/web.php](file:///d:/Proyek%20Coding/Laravel/sistem_kepegawaian_teknik/routes/web.php#L45-L51)
2. 📦 **Model:** [app/Models/PengajuanSuratTugas.php](file:///d:/Proyek%20Coding/Laravel/sistem_kepegawaian_teknik/app/Models/PengajuanSuratTugas.php)
3. ⚙️ **Controller:** [app/Http/Controllers/SuratTugasController.php](file:///d:/Proyek%20Coding/Laravel/sistem_kepegawaian_teknik/app/Http/Controllers/SuratTugasController.php)
4. 🖥️ **Views (Tampilan):**
   * Halaman Riwayat: [index.blade.php](file:///d:/Proyek%20Coding/Laravel/sistem_kepegawaian_teknik/resources/views/surat-tugas/index.blade.php)
   * Halaman Buat Baru: [create.blade.php](file:///d:/Proyek%20Coding/Laravel/sistem_kepegawaian_teknik/resources/views/surat-tugas/create.blade.php)
   * Halaman Edit: [edit.blade.php](file:///d:/Proyek%20Coding/Laravel/sistem_kepegawaian_teknik/resources/views/surat-tugas/edit.blade.php)

---

## 1. 🛣️ Kupas Tuntas: Rute (Routes)
Rute ditulis di dalam file `routes/web.php` di dalam kelompok (middleware) yang hanya bisa diakses oleh pengguna dengan peran (**role**) **Dosen**.

```php
Route::middleware('role:Dosen')->group(function () {
    Route::get('/surat-tugas', [SuratTugasController::class, 'index'])->name('surat-tugas.index');
    Route::get('/surat-tugas/buat', [SuratTugasController::class, 'create'])->name('surat-tugas.create');
    Route::post('/surat-tugas', [SuratTugasController::class, 'store'])->name('surat-tugas.store');
    Route::get('/surat-tugas/{id}/edit', [SuratTugasController::class, 'edit'])->name('surat-tugas.edit');
    Route::put('/surat-tugas/{id}', [SuratTugasController::class, 'update'])->name('surat-tugas.update');
    Route::delete('/surat-tugas/{id}', [SuratTugasController::class, 'destroy'])->name('surat-tugas.destroy');
    Route::post('/surat-tugas/{id}/ajukan', [SuratTugasController::class, 'ajukan'])->name('surat-tugas.ajukan');
});
```

### Penjelasan Baris demi Baris:
* **`Route::get('/surat-tugas', ...)`**: Mengarahkan ke halaman daftar surat tugas. (Membuka menu utama).
* **`Route::get('/surat-tugas/buat', ...)`**: Membuka lembar formulir kosong untuk membuat pengajuan baru.
* **`Route::post('/surat-tugas', ...)`**: Mengirim data formulir baru yang sudah diisi ke database untuk disimpan.
* **`Route::get('/surat-tugas/{id}/edit', ...)`**: Membuka kembali data surat tertentu (`{id}`) untuk diperbaiki.
* **`Route::put('/surat-tugas/{id}', ...)`**: Menyimpan hasil perubahan dari pengeditan surat.
* **`Route::delete('/surat-tugas/{id}', ...)`**: Menghapus draf surat tugas dari sistem.
* **`Route::post('/surat-tugas/{id}/ajukan', ...)`**: Mengunci draf surat dan mengirimkannya ke Operator/Pimpinan untuk diperiksa.

---

## 2. 📦 Kupas Tuntas: Model
Model berada di `app/Models/PengajuanSuratTugas.php`. File ini mendefinisikan tabel database dan hubungannya.

```php
class PengajuanSuratTugas extends Model
{
    protected $table = 'pengajuan_surat_tugas';
    protected $primaryKey = 'id_surat_tugas';
    public $timestamps = false;
    protected $guarded = ['id_surat_tugas'];

    // Relasi ke Pemilik Surat (Pengguna)
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // Relasi Polymorphic ke Riwayat Verifikasi
    public function riwayatVerifikasi()
    {
        return $this->morphMany(
            RiwayatVerifikasi::class,
            'referensi',
            'nama_tabel_referensi',
            'id_data_referensi',
            'id_surat_tugas'
        );
    }
}
```

### Penjelasan Fitur Model:
1. **`protected $table = 'pengajuan_surat_tugas';`**: Memberitahu Laravel bahwa tabel di database bernama `pengajuan_surat_tugas`.
2. **`protected $primaryKey = 'id_surat_tugas';`**: Menentukan kolom kunci utama (ID unik) tabel ini.
3. **`protected $guarded = ['id_surat_tugas'];`**: Melindungi kolom kunci utama agar tidak bisa diubah sembarangan secara massal.
4. **`pengguna()`**: Menghubungkan surat tugas ini dengan siapa pegawai yang mengajukannya (Setiap 1 surat dimiliki oleh 1 pengguna).
5. **`riwayatVerifikasi()`**: Menghubungkan surat tugas dengan riwayat pemeriksaannya oleh operator atau pimpinan.

---

## 3. ⚙️ Kupas Tuntas: Koki Utama (Controller)
Controller berada di `app/Http/Controllers/SuratTugasController.php`. Ini adalah tempat beradanya logika aplikasi.

Berikut penjelasan fungsi-fungsi penting di dalamnya:

### A. Fungsi `index()` (Melihat Daftar Surat)
```php
public function index()
{
    $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())
        ->orderBy('tanggal_pengajuan', 'desc')
        ->get();

    return view('surat-tugas.index', compact('suratTugas'));
}
```
* **Cara kerja:** Mengambil daftar surat tugas milik pengguna yang sedang login (`Auth::id()`), diurutkan dari yang terbaru (`desc`), lalu mengirimkannya ke tampilan `index.blade.php`.

### B. Fungsi `store()` (Menyimpan Pengajuan Baru)
Fungsi ini memiliki beberapa tahap logika yang ketat:

1. **Validasi Input:**
   ```php
   $request->validate([
       'perihal_kegiatan' => 'required|string|max:1000',
       'tanggal_mulai_pelaksanaan' => 'required|date',
       'tanggal_selesai_pelaksanaan' => 'required|date|after_or_equal:tanggal_mulai_pelaksanaan',
       'berkas_lampiran_pendukung' => 'required|array',
       'berkas_lampiran_pendukung.*' => 'file|mimes:pdf|max:2048',
   ]);
   ```
   * *Logika:* Memastikan perihal diisi, tanggal mulai & selesai valid (tanggal selesai tidak boleh sebelum tanggal mulai), serta melampirkan berkas PDF yang tidak boleh lebih dari 2 MB per file.

2. **Validasi Jadwal Bentrok (Overlap):**
   ```php
   $overlap = PengajuanSuratTugas::where('id_pengguna', Auth::id())
       ->where('status_persetujuan', '!=', 'Ditolak')
       ->where(function ($query) use ($request) {
           $query->where('tanggal_mulai_pelaksanaan', '<=', $request->tanggal_selesai_pelaksanaan)
                 ->where('tanggal_selesai_pelaksanaan', '>=', $request->tanggal_mulai_pelaksanaan);
       })
       ->exists();
   ```
   * *Logika:* Mengecek ke database apakah pengguna sudah memiliki surat tugas lain yang tanggal pelaksanaannya bertabrakan/tumpang tindih di rentang tanggal tersebut. Jika ada, pengajuan ditolak langsung sebelum disimpan.

3. **Menghitung Durasi Hari Otomatis:**
   ```php
   $mulai = Carbon::parse($request->tanggal_mulai_pelaksanaan);
   $selesai = Carbon::parse($request->tanggal_selesai_pelaksanaan);
   $jumlah_hari = $mulai->diffInDays($selesai) + 1;
   ```
   * *Logika:* Menggunakan pustaka tanggal `Carbon` untuk menghitung selisih hari ditambah 1 (contoh: mulai tanggal 12 sampai 12 dihitung sebagai 1 hari kerja).

4. **Mengunggah & Menyimpan Berkas PDF:**
   ```php
   if ($request->hasFile('berkas_lampiran_pendukung')) {
       foreach ($request->file('berkas_lampiran_pendukung') as $index => $file) {
           $nama_file = 'ST_' . Auth::id() . '_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
           $path_berkas[] = $file->storeAs('berkas_surat', $nama_file, 'public');
       }
   }
   ```
   * *Logika:* Memberi nama unik pada file PDF dengan format `ST_[IDUser]_[Waktu]_[NomorIndex].pdf` lalu menyimpannya di folder `storage/app/public/berkas_surat`. Nama file ini diubah menjadi format JSON untuk disimpan di database database.

### C. Fungsi `ajukan()` (Mengirim ke Pimpinan)
```php
public function ajukan($id)
{
    $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())->findOrFail($id);
    
    if ($suratTugas->status_persetujuan !== 'Draf') {
        return back()->with('error', 'Akses ditolak!');
    }

    $suratTugas->status_persetujuan = 'Diajukan';
    $suratTugas->save();

    return redirect()->route('surat-tugas.index')->with('success', 'Berhasil diajukan!');
}
```
* **Cara kerja:** Mengubah status dari **Draf** menjadi **Diajukan**. Begitu status berubah, surat tidak dapat lagi diedit atau dihapus oleh Dosen karena datanya telah "terkunci" untuk diperiksa Operator.

---

## 4. 🖥️ Kupas Tuntas: Tampilan (Views)

### A. Tampilan Riwayat: `index.blade.php`
Halaman ini berupa daftar tabel.
* **Logika Percabangan Status (@if):**
  Untuk membedakan warna label status pengajuan:
  ```html
  @if($surat->status_persetujuan == 'Draf')
      <span class="bg-gray-300 rounded-md">Draf</span>
  @elseif($surat->status_persetujuan == 'Diajukan')
      <span class="bg-[#D97706] text-white">Menunggu</span>
  @endif
  ```
* **Tombol Kondisional:**
  Tombol **Ajukan**, **Edit**, dan **Hapus** dibungkus di dalam kondisi `@if($surat->status_persetujuan == 'Draf')`. Jika statusnya sudah diajukan, maka tombol-tombol tersebut disembunyikan dan diganti dengan label teks **Terkunci**.
* **SweetAlert2 (Pop-up Konfirmasi):**
  Untuk mencegah pengguna tidak sengaja menekan tombol hapus atau ajukan, dipasang skrip javascript yang memunculkan kotak pertanyaan sebelum mengirimkan formulir (`event.preventDefault()`).

### B. Tampilan Formulir: `create.blade.php`
Halaman ini adalah form pengisian data baru.
* **Keamanan Frontend:**
  Sebelum data dikirim ke server Laravel, Javascript di sisi browser melakukan pengecekan ganda:
  1. **Tanggal kedaluwarsa:** Mencegah pengguna memilih tanggal pelaksanaan yang sudah lewat dari hari ini.
  2. **Ukuran File:** Memeriksa ukuran berkas PDF yang dipilih. Jika ada file yang lebih dari 2 Megabyte, browser langsung membatalkan proses submit dan menampilkan pesan peringatan SweetAlert.

### C. Tampilan Perbaikan: `edit.blade.php`
Halaman untuk mengubah data.
* **Memuat Data Lama:**
  Menggunakan fungsi `old('nama_input', $data->nilai_default)` agar formulir terisi otomatis dengan data yang telah disimpan sebelumnya.
* **Tinjau Berkas Aktif:**
  Menampilkan tautan unduhan dokumen PDF yang saat ini terunggah di database menggunakan perintah:
  `@foreach ($berkas_lampiran as $berkas)` sehingga pengguna bisa melihat berkas lamanya sebelum memutuskan untuk mengganti dengan berkas baru.

---

## 🔄 Alur Hidup Pengajuan Surat Tugas
```mermaid
graph TD
    A[Dosen Membuat Draf Surat] --> B{Status: Draf}
    B -->|Bisa Diubah / Dihapus| C[Edit / Hapus]
    B -->|Tekan Tombol Ajukan| D[Kirim Verifikasi]
    D --> E{Status: Diajukan}
    E -->|Data Terkunci| F[Diperiksa Operator & Pimpinan]
    F -->|Jika Ditolak| G[Status: Ditolak - Terbuka untuk Diajukan Ulang]
    F -->|Jika Disetujui| H[Status: Disetujui Pimpinan - Selesai]
```

Dokumen ini mencakup seluruh bagian penting dari fitur Surat Tugas di sistem kepegawaian Anda. Dengan memahami pola MVC ini, Anda dapat dengan mudah mengembangkan atau mendebug fitur serupa lainnya!
