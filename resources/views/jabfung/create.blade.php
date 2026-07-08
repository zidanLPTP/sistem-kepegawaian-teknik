@extends('layouts.app')
@section('title', 'Ajukan Jabfung')
@section('header', 'Pengajuan Jabfung')

@section('content')
    <div class="animate__animated animate__zoomIn max-w-3xl mx-auto">
        <a href="{{ route('jabfung.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            ← Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Form Jabatan
                Akademik</h3>

            <div
                class="bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-6 shadow-[2px_2px_0px_0px_#0F172A] flex items-center justify-between mb-6">
                <div>
                    <h4 class="font-black uppercase text-gray-500 text-sm">Jabatan Saat Ini:</h4>
                    <p class="font-black text-2xl uppercase text-[#0F172A]">
                        @if ($jabfungTerakhir)
                            {{ $jabfungTerakhir->nama_jabatan }}
                        @else
                            <span class="text-[#DC2626]">Belum Ada</span>
                        @endif
                    </p>
                </div>
                <div class="text-4xl">🏛️</div>
            </div>

            <form id="form-jabfung" action="{{ route('jabfung.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 text-[#0F172A]">
                @csrf
                <div>
                    <label for="nama_jabatan" class="block text-xl font-bold mb-2 uppercase">Pilih Jabatan Tujuan <span
                            class="text-[#DC2626]">*</span></label>
                    <select id="nama_jabatan" name="nama_jabatan" required
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-lg font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors cursor-pointer">
                        <option value="" disabled selected>-- Pilih Jabatan --</option>
                        @foreach ($hierarkiJabfung as $index => $jabatan)
                            @if ($index > $indexSekarang)
                                <option value="{{ $jabatan }}">{{ $jabatan }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>



                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- SK CPNS -->
                    <div>
                        <label for="sk_cpns" class="block text-lg font-bold mb-2">1. SK CPNS (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="sk_cpns" name="sk_cpns" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                    <!-- SK PNS -->
                    <div>
                        <label for="sk_pns" class="block text-lg font-bold mb-2">2. SK PNS (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="sk_pns" name="sk_pns" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                    <!-- PAK -->
                    <div>
                        <label for="pak" class="block text-lg font-bold mb-2">3. PAK (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="pak" name="pak" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                    <!-- Publikasi -->
                    <div>
                        <label for="publikasi" class="block text-lg font-bold mb-2">4. Publikasi (PDF) <span
                                class="text-[#DC2626]">*</span></label>
                        <div
                            class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                            <input type="file" id="publikasi" name="publikasi" accept=".pdf" required
                                class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-xl py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase tracking-wider mt-8">
                    Ajukan Jabfung Baru
                </button>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 untuk Validasi Frontend -->
    <script>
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


        });
    </script>
@endsection
