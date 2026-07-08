@extends('layouts.app')

@section('title', 'Buat Pengajuan Surat Tugas')
@section('header', 'Pengajuan Baru')

@section('content')
    <div class="animate__animated animate__fadeInUp max-w-3xl mx-auto">

        <!-- Tombol Kembali -->
        <a href="{{ route('surat-tugas.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            ← Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Form Surat Tugas
            </h3>

            <form id="form-pengajuan-surat" action="{{ route('surat-tugas.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 text-[#0F172A]">
                @csrf

                <!-- Input Perihal -->
                <div>
                    <label for="perihal_kegiatan" class="block text-lg font-bold mb-2">Perihal Kegiatan <span
                            class="text-[#DC2626]">*</span></label>
                    <textarea id="perihal_kegiatan" name="perihal_kegiatan" rows="3" required
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-base font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors resize-none"
                        placeholder="Contoh: Mengikuti Seminar Robot Bola di ERC..."></textarea>
                </div>

                <!-- Grid Tanggal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal_mulai_pelaksanaan" class="block text-lg font-bold mb-2">Tanggal Mulai <span
                                class="text-[#DC2626]">*</span></label>
                        <input type="date" id="tanggal_mulai_pelaksanaan" name="tanggal_mulai_pelaksanaan" required min="{{ date('Y-m-d') }}"
                            class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-base font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors">
                    </div>
                    <div>
                        <label for="tanggal_selesai_pelaksanaan" class="block text-lg font-bold mb-2">Tanggal Selesai <span
                                class="text-[#DC2626]">*</span></label>
                        <input type="date" id="tanggal_selesai_pelaksanaan" name="tanggal_selesai_pelaksanaan" required min="{{ date('Y-m-d') }}"
                            class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-base font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors">
                    </div>
                </div>

                <!-- Input File Pendukung -->
                <div>
                    <label for="berkas_lampiran_pendukung" class="block text-lg font-bold mb-2">Lampiran Pendukung (PDF) <span class="text-[#DC2626]">*</span></label>
                    <div
                        class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                        <input type="file" id="berkas_lampiran_pendukung" name="berkas_lampiran_pendukung[]" accept=".pdf" multiple
                            required
                            class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                    </div>
                    <p class="font-bold text-sm text-gray-600 mt-2">* Bisa memilih lebih dari 1 file PDF (tahan tombol Ctrl/Cmd saat memilih). Maksimal 2 MB per file.</p>
                </div>

                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-lg py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase tracking-wider mt-8">
                    Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 untuk Error / Success -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Jika ada error validasi
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Valid!',
                    html: '<ul class="text-left font-bold pl-4 text-[#DC2626]">@foreach($errors->all() as $error) <li class="list-disc">{{ $error }}</li> @endforeach</ul>',
                    confirmButtonColor: '#DC2626',
                    background: '#F8F9FA',
                    color: '#0F172A',
                    customClass: {
                        popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                        title: 'font-black uppercase tracking-tight text-2xl text-[#DC2626]',
                        confirmButton: 'border-2 border-[#0F172A] bg-[#DC2626] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                    }
                });
            @endif
            // Validasi Frontend saat Submit
            document.getElementById('form-pengajuan-surat').addEventListener('submit', function(e) {
                // Cek Tanggal Kedaluwarsa
                const startDate = document.getElementById('tanggal_mulai_pelaksanaan').value;
                const endDate = document.getElementById('tanggal_selesai_pelaksanaan').value;
                
                // Ambil tanggal hari ini (tanpa jam) dengan penyesuaian zona waktu lokal klien
                const now = new Date();
                const today = new Date(now.getTime() - (now.getTimezoneOffset() * 60000)).toISOString().split('T')[0];

                if (startDate < today || endDate < today) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'TANGGAL KEDALUWARSA!',
                        text: 'Anda tidak dapat mengajukan Surat Tugas untuk tanggal yang sudah berlalu.',
                        confirmButtonColor: '#DC2626',
                        background: '#F8F9FA',
                        color: '#0F172A',
                        customClass: {
                            popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                            title: 'font-black uppercase tracking-tight text-2xl text-[#DC2626]',
                            confirmButton: 'border-2 border-[#0F172A] bg-[#DC2626] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                        }
                    });
                    return;
                }

                // Cek Ukuran File (Maksimal 2MB per file)
                const fileInput = document.getElementById('berkas_lampiran_pendukung');
                if (fileInput.files.length > 0) {
                    for (let i = 0; i < fileInput.files.length; i++) {
                        if (fileInput.files[i].size > 2 * 1024 * 1024) { // 2MB dalam bytes
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: 'UKURAN FILE BERLEBIH!',
                                text: 'File "' + fileInput.files[i].name + '" berukuran lebih dari 2 MB. Silakan kompres file Anda terlebih dahulu.',
                                confirmButtonColor: '#DC2626',
                                background: '#F8F9FA',
                                color: '#0F172A',
                                customClass: {
                                    popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                                    title: 'font-black uppercase tracking-tight text-2xl text-[#DC2626]',
                                    confirmButton: 'border-2 border-[#0F172A] bg-[#DC2626] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                                }
                            });
                            return;
                        }
                    }
                }
            });
        });
    </script>
@endsection