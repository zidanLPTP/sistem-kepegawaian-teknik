@extends('layouts.app')

@section('title', 'Ajukan Kenaikan Pangkat')
@section('header', 'Pengajuan Pangkat')

@section('content')
    <div class="animate__animated animate__zoomIn max-w-3xl mx-auto">

        <a href="{{ route('kepangkatan.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            ← Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Form Kenaikan
                Pangkat</h3>

            <form action="{{ route('kepangkatan.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 mt-4 text-[#0F172A]">
                @csrf

                <!-- Info Pangkat Saat Ini -->
                <div
                    class="bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-6 shadow-[2px_2px_0px_0px_#0F172A] flex items-center justify-between">
                    <div>
                        <h4 class="font-black uppercase text-gray-500 text-sm">Pangkat Saat Ini:</h4>
                        <p class="font-black text-2xl uppercase text-[#0F172A]">
                            @if($pangkatTerakhir)
                                {{ $pangkatTerakhir->nama_pangkat }} ({{ $pangkatTerakhir->golongan_ruang }})
                            @else
                                <span class="text-[#DC2626]">Belum Memiliki Pangkat (CPNS/Baru)</span>
                            @endif
                        </p>
                    </div>
                    <div class="text-4xl">🎓</div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Pangkat & Golongan Tujuan -->
                    <div class="md:col-span-2">
                        <label for="pangkat_tujuan" class="block text-xl font-bold mb-2 uppercase">Pilih Pangkat & Golongan
                            Tujuan</label>
                        <select id="pangkat_tujuan" name="pangkat_tujuan" required
                            class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-base font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors cursor-pointer">
                            <option value="" disabled selected>-- Pilih Pangkat yang Lebih Tinggi --</option>

                            <!-- Looping hanya menampilkan pangkat di atas pangkat saat ini -->
                            @foreach($kumpulanGolongan as $index => $golongan)
                                @if($index > $indexSekarang)
                                    <option value="{{ $hierarkiGolongan[$golongan] }}|{{ $golongan }}">
                                        Gol. {{ $golongan }} - {{ $hierarkiGolongan[$golongan] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        <input type="hidden" name="nama_pangkat" id="hidden_nama_pangkat">
                        <input type="hidden" name="golongan_ruang" id="hidden_golongan_ruang">
                    </div>
                </div>



                <!-- Lampiran Dokumen -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label for="sk_cpns" class="block text-lg font-bold mb-2">1. SK CPNS (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="sk_cpns" name="sk_cpns" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label for="sk_pns" class="block text-lg font-bold mb-2">2. SK PNS (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="sk_pns" name="sk_pns" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label for="pak" class="block text-lg font-bold mb-2">3. PAK (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="pak" name="pak" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label for="publikasi" class="block text-lg font-bold mb-2">4. Publikasi (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="publikasi" name="publikasi" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-4 file:py-2 file:px-4 file:border-2 file:border-[#0F172A] file:rounded-md file:text-sm file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                </div>
                <p class="font-bold text-sm text-gray-600 mt-2">* Maksimal ukuran file 2 MB per dokumen. Harus berformat
                    .pdf</p>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-lg py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase tracking-wider mt-8">
                    Ajukan Pangkat Baru
                </button>
            </form>
        </div>
    </div>

    <!-- SweetAlert Error Validation -->
    <script>
        document.getElementById('pangkat_tujuan').addEventListener('change', function () {
            let nilai = this.value.split('|');
            document.getElementById('hidden_nama_pangkat').value = nilai[0];
            document.getElementById('hidden_golongan_ruang').value = nilai[1];
        });

        document.addEventListener('DOMContentLoaded', function () {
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
                                });
    </script>
@endsection