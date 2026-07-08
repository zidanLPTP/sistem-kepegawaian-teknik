@extends('layouts.app')

@section('title', 'Edit Pengajuan Pangkat')
@section('header', 'Edit Pangkat')

@section('content')
    <div class="animate__animated animate__zoomIn max-w-3xl mx-auto">

        <a href="{{ route('kepangkatan.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            ← Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Edit Kenaikan
                Pangkat</h3>

            <form action="{{ route('kepangkatan.update', $pangkat->id_pangkat) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 mt-4 form-simpan text-[#0F172A]">
                @csrf
                @method('PUT')

                <!-- Pangkat Saat Ini -->
                <div
                    class="bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-6 shadow-[2px_2px_0px_0px_#0F172A] flex items-center justify-between">
                    <div>
                        <h4 class="font-black uppercase text-gray-500 text-sm">Pangkat Saat Ini:</h4>
                        <p class="font-black text-2xl uppercase text-[#0F172A]">
                            @if ($pangkatTerakhir)
                                {{ $pangkatTerakhir->nama_pangkat }} ({{ $pangkatTerakhir->golongan_ruang }})
                            @else
                                <span class="text-[#DC2626]">Belum Memiliki Pangkat (CPNS/Baru)</span>
                            @endif
                        </p>
                    </div>
                    <div class="text-4xl">🎓</div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Pangkat & Golongan -->
                    <div class="md:col-span-2">
                        <label for="pangkat_tujuan" class="block text-lg font-bold mb-2">Pilih Pangkat & Golongan
                            <span class="text-[#DC2626]">*</span></label>
                        <select id="pangkat_tujuan" name="pangkat_tujuan" required
                            class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-base font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors cursor-pointer">
                            <option value="" disabled>-- Pilih Pangkat yang Lebih Tinggi --</option>

                            <!-- Looping hanya menampilkan pangkat di atas pangkat saat ini -->
                            @foreach ($kumpulanGolongan as $index => $golongan)
                                @if ($index > $indexSekarang)
                                    <option value="{{ $hierarkiGolongan[$golongan] }}|{{ $golongan }}"
                                        {{ $pangkat->golongan_ruang == $golongan ? 'selected' : '' }}>
                                        Gol. {{ $golongan }} - {{ $hierarkiGolongan[$golongan] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        <input type="hidden" name="nama_pangkat" id="hidden_nama_pangkat"
                            value="{{ old('nama_pangkat', $pangkat->nama_pangkat) }}">
                        <input type="hidden" name="golongan_ruang" id="hidden_golongan_ruang"
                            value="{{ old('golongan_ruang', $pangkat->golongan_ruang) }}">
                    </div>
                </div>



                @php
                    $berkas = json_decode($pangkat->berkas_pendukung_surat_keputusan, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $berkas = ['sk_cpns' => $pangkat->berkas_pendukung_surat_keputusan];
                    }
                @endphp

                <!-- Lampiran Dokumen -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- SK CPNS -->
                    <div>
                        <label for="sk_cpns" class="block text-lg font-bold mb-2">1. SK CPNS (PDF)</label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="sk_cpns" name="sk_cpns" accept=".pdf"
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                        @if (isset($berkas['sk_cpns']))
                            <p class="font-bold text-sm text-[#059669] mt-2"><a
                                    href="{{ asset('storage/' . $berkas['sk_cpns']) }}" target="_blank"
                                    class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                        @endif
                    </div>
                    <!-- SK PNS -->
                    <div>
                        <label for="sk_pns" class="block text-lg font-bold mb-2">2. SK PNS (PDF)</label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="sk_pns" name="sk_pns" accept=".pdf"
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                        @if (isset($berkas['sk_pns']))
                            <p class="font-bold text-sm text-[#059669] mt-2"><a
                                    href="{{ asset('storage/' . $berkas['sk_pns']) }}" target="_blank"
                                    class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                        @endif
                    </div>
                    <!-- PAK -->
                    <div>
                        <label for="pak" class="block text-lg font-bold mb-2">3. PAK (PDF)</label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="pak" name="pak" accept=".pdf"
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                        @if (isset($berkas['pak']))
                            <p class="font-bold text-sm text-[#059669] mt-2"><a
                                    href="{{ asset('storage/' . $berkas['pak']) }}" target="_blank"
                                    class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                        @endif
                    </div>
                    <!-- Publikasi -->
                    <div>
                        <label for="publikasi" class="block text-lg font-bold mb-2">4. Publikasi (PDF)</label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="publikasi" name="publikasi" accept=".pdf"
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                        @if (isset($berkas['publikasi']))
                            <p class="font-bold text-sm text-[#059669] mt-2"><a
                                    href="{{ asset('storage/' . $berkas['publikasi']) }}" target="_blank"
                                    class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                        @endif
                    </div>
                </div>
                <p class="font-bold text-sm text-gray-600 mt-2">* Kosongkan file jika tidak ingin mengubah dokumen tersebut.
                </p>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-lg py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase tracking-wider mt-8">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- SweetAlert Error Validation -->
    <script>
        document.getElementById('pangkat_tujuan').addEventListener('change', function() {
            let nilai = this.value.split('|');
            document.getElementById('hidden_nama_pangkat').value = nilai[0];
            document.getElementById('hidden_golongan_ruang').value = nilai[1];
        });

        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Valid!',
                    html: '<ul class="text-left font-bold pl-4 text-[#DC2626]">@foreach ($errors->all() as $error) <li class="list-disc">{{ $error }}</li> @endforeach</ul>',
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

            // Konfirmasi Simpan
            document.querySelectorAll('.form-simpan').forEach(form => {
                form.addEventListener('submit', function(e) {


                    e.preventDefault();
                    Swal.fire({
                        title: 'SIMPAN PERUBAHAN?',
                        text: "Pastikan data yang Anda ubah sudah benar.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'YA, SIMPAN!',
                        cancelButtonText: 'BATAL',
                        background: '#F8F9FA',
                        color: '#0F172A',
                        confirmButtonColor: '#059669',
                        cancelButtonColor: '#0F172A',
                        customClass: {
                            popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                            title: 'font-black uppercase text-2xl text-[#8B0000]',
                            confirmButton: 'border-2 border-[#0F172A] bg-[#059669] text-white font-black uppercase rounded-lg px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all',
                            cancelButton: 'border-2 border-[#0F172A] bg-[#0F172A] text-white font-black uppercase rounded-lg px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
