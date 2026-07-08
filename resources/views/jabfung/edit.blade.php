@extends('layouts.app')
@section('title', 'Edit Jabfung')
@section('header', 'Edit Jabfung')

@section('content')
    <div class="animate__animated animate__zoomIn max-w-3xl mx-auto">
        <a href="{{ route('jabfung.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            ← Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Edit Jabatan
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

            <form action="{{ route('jabfung.update', $jabfung->id_jabatan_fungsional) }}" method="POST"
                enctype="multipart/form-data" class="space-y-6 form-simpan text-[#0F172A]">
                @csrf
                @method('PUT')
                <div>
                    <label for="nama_jabatan" class="block text-lg font-bold mb-2">Pilih Jabatan Tujuan <span
                            class="text-[#DC2626]">*</span></label>
                    <select id="nama_jabatan" name="nama_jabatan" required
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-base font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors cursor-pointer">
                        <option value="" disabled>-- Pilih Jabatan --</option>
                        @foreach ($hierarkiJabfung as $index => $jabatan)
                            @if ($index > $indexSekarang)
                                <option value="{{ $jabatan }}"
                                    {{ $jabfung->nama_jabatan == $jabatan ? 'selected' : '' }}>
                                    {{ $jabatan }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>



                <div>
                    <label class="block text-lg font-bold mb-2">Lampiran Berkas Pendukung (PDF)</label>
                    <p class="font-bold text-sm text-gray-600 mb-4">* Kosongkan input file jika tidak ingin mengubah file
                        saat ini.</p>

                    @php
                        $berkas = json_decode($jabfung->berkas_pendukung_surat_keputusan, true);
                        if (!is_array($berkas)) {
                            $berkas = ['sk_cpns' => $jabfung->berkas_pendukung_surat_keputusan];
                        }
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- SK CPNS -->
                        <div>
                            <label for="sk_cpns" class="block text-base font-bold mb-2">1. SK CPNS</label>
                            <div
                                class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                                <input type="file" id="sk_cpns" name="sk_cpns" accept=".pdf"
                                    class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                            </div>
                            @if (isset($berkas['sk_cpns']))
                                <p class="font-bold text-sm text-[#059669] mt-2"><a
                                        href="{{ asset('storage/' . $berkas['sk_cpns']) }}" target="_blank"
                                        class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                            @endif
                        </div>

                        <!-- SK PNS -->
                        <div>
                            <label for="sk_pns" class="block text-base font-bold mb-2">2. SK PNS</label>
                            <div
                                class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                                <input type="file" id="sk_pns" name="sk_pns" accept=".pdf"
                                    class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                            </div>
                            @if (isset($berkas['sk_pns']))
                                <p class="font-bold text-sm text-[#059669] mt-2"><a
                                        href="{{ asset('storage/' . $berkas['sk_pns']) }}" target="_blank"
                                        class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                            @endif
                        </div>

                        <!-- PAK -->
                        <div>
                            <label for="pak" class="block text-base font-bold mb-2">3. PAK</label>
                            <div
                                class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                                <input type="file" id="pak" name="pak" accept=".pdf"
                                    class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                            </div>
                            @if (isset($berkas['pak']))
                                <p class="font-bold text-sm text-[#059669] mt-2"><a
                                        href="{{ asset('storage/' . $berkas['pak']) }}" target="_blank"
                                        class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                            @endif
                        </div>

                        <!-- Publikasi -->
                        <div>
                            <label for="publikasi" class="block text-base font-bold mb-2">4. Publikasi</label>
                            <div
                                class="relative bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2 shadow-[2px_2px_0px_0px_#0F172A] focus-within:bg-[#FFFDEB] transition-colors overflow-hidden">
                                <input type="file" id="publikasi" name="publikasi" accept=".pdf"
                                    class="w-full font-bold text-[#0F172A] file:mr-2 file:py-1.5 file:px-3 file:border-2 file:border-[#0F172A] file:rounded-md file:text-xs file:font-black file:bg-[#8B0000] file:text-white hover:file:bg-[#0F172A] file:transition-colors file:cursor-pointer cursor-pointer">
                            </div>
                            @if (isset($berkas['publikasi']))
                                <p class="font-bold text-sm text-[#059669] mt-2"><a
                                        href="{{ asset('storage/' . $berkas['publikasi']) }}" target="_blank"
                                        class="underline hover:text-[#0F172A]">Lihat Berkas Saat Ini</a></p>
                            @endif
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-lg py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase tracking-wider mt-8">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 untuk Error / Success -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Jika ada error validasi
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
