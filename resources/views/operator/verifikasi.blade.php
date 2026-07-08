@extends('layouts.app')

@section('title', 'Verifikasi Berkas')
@section('header', 'Ruang Operator')

@section('content')
    <div class="animate__animated animate__fadeIn">

        <!-- Header Section -->
        <div class="bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-xl p-6 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-2xl font-black uppercase tracking-tight">Antrean Verifikasi Berkas</h3>
            <p class="font-bold text-gray-200 mt-2">Periksa kelengkapan dokumen. Jika valid, teruskan ke Pimpinan. Jika
                buram/salah, tolak agar Dosen bisa memperbaiki.</p>
        </div>

        <!-- Antrean Jabatan Fungsional -->
        <div class="mb-10 bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] overflow-hidden">
            <div
                class="bg-[#0F172A] text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-2 border-[#0F172A]">
                <span>Jabatan Fungsional</span>
                <span
                    class="bg-[#F8F9FA] text-[#0F172A] px-3 py-1 rounded-md text-sm border-2 border-[#0F172A] font-black shadow-[2px_2px_0px_0px_#0F172A]">{{ $jabfung->count() }}
                    Antrean</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FA] border-b-2 border-[#0F172A] text-[#0F172A] text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-2 border-[#0F172A]">Nama Dosen</th>
                            <th class="p-4 border-r-2 border-[#0F172A]">Pengajuan</th>
                            <th class="p-4 border-r-2 border-[#0F172A] text-center w-32">Berkas</th>
                            <th class="p-4 text-center w-64">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#0F172A] text-[#0F172A]">
                        @forelse($jabfung as $jf)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-2 border-[#0F172A]">{{ $jf->pengguna->nama_pengguna }}</td>
                                <td class="p-4 border-r-2 border-[#0F172A] uppercase text-[#8B0000] font-black">
                                    {{ $jf->nama_jabatan }}
                                </td>
                                <td class="p-4 border-r-2 border-[#0F172A] text-center">
                                    @php
                                        $berkas = json_decode($jf->berkas_pendukung_surat_keputusan, true);
                                    @endphp
                                    @if(is_array($berkas))
                                        <div class="flex flex-col gap-1 items-center">
                                            @if(isset($berkas['sk_cpns']))
                                                <a href="{{ asset('storage/' . $berkas['sk_cpns']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    SK CPNS
                                                </a>
                                            @endif
                                            @if(isset($berkas['sk_pns']))
                                                <a href="{{ asset('storage/' . $berkas['sk_pns']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    SK PNS
                                                </a>
                                            @endif
                                            @if(isset($berkas['pak']))
                                                <a href="{{ asset('storage/' . $berkas['pak']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    PAK
                                                </a>
                                            @endif
                                            @if(isset($berkas['publikasi']))
                                                <a href="{{ asset('storage/' . $berkas['publikasi']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    Publikasi
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <a href="{{ asset('storage/' . $jf->berkas_pendukung_surat_keputusan) }}" target="_blank"
                                            class="inline-block bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Lihat
                                        </a>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <form
                                            action="{{ route('verifikasi.proses', ['jenis' => 'jabfung', 'id' => $jf->id_jabatan_fungsional]) }}"
                                            method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit" name="aksi" value="verifikasi"
                                                class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Verifikasi</button>
                                        </form>
                                        <form id="form_tolak_jabfung_{{ $jf->id_jabatan_fungsional }}"
                                            action="{{ route('verifikasi.proses', ['jenis' => 'jabfung', 'id' => $jf->id_jabatan_fungsional]) }}"
                                            method="POST" class="inline m-0">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="hidden" name="catatan"
                                                id="catatan_jabfung_{{ $jf->id_jabatan_fungsional }}">
                                            <button type="button"
                                                onclick="tolakDenganCatatan('jabfung', '{{ $jf->id_jabatan_fungsional }}')"
                                                class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-[#0F172A]">
                                    <h4 class="text-xl font-black uppercase tracking-wide">Tidak Ada Antrean</h4>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Antrean Pangkat -->
        <div class="mb-10 bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] overflow-hidden">
            <div
                class="bg-[#0F172A] text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-2 border-[#0F172A]">
                <span>Pangkat / Golongan</span>
                <span
                    class="bg-[#F8F9FA] text-[#0F172A] px-3 py-1 rounded-md text-sm border-2 border-[#0F172A] font-black shadow-[2px_2px_0px_0px_#0F172A]">{{ $pangkat->count() }}
                    Antrean</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FA] border-b-2 border-[#0F172A] text-[#0F172A] text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-2 border-[#0F172A]">Nama Dosen</th>
                            <th class="p-4 border-r-2 border-[#0F172A]">Pangkat Tujuan</th>
                            <th class="p-4 border-r-2 border-[#0F172A] text-center w-32">Berkas</th>
                            <th class="p-4 text-center w-64">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#0F172A] text-[#0F172A]">
                        @forelse($pangkat as $pk)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-2 border-[#0F172A]">{{ $pk->pengguna->nama_pengguna }}</td>
                                <td class="p-4 border-r-2 border-[#0F172A] uppercase text-[#8B0000] font-black">
                                    {{ $pk->nama_pangkat }} ({{ $pk->golongan_ruang }})
                                </td>
                                <td class="p-4 border-r-2 border-[#0F172A] text-center">
                                    @php
                                        $berkas_pk = json_decode($pk->berkas_pendukung_surat_keputusan, true);
                                    @endphp
                                    @if(is_array($berkas_pk))
                                        <div class="flex flex-col gap-1 items-center">
                                            @if(isset($berkas_pk['sk_cpns']))
                                                <a href="{{ asset('storage/' . $berkas_pk['sk_cpns']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    SK CPNS
                                                </a>
                                            @endif
                                            @if(isset($berkas_pk['sk_pns']))
                                                <a href="{{ asset('storage/' . $berkas_pk['sk_pns']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    SK PNS
                                                </a>
                                            @endif
                                            @if(isset($berkas_pk['pak']))
                                                <a href="{{ asset('storage/' . $berkas_pk['pak']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    PAK
                                                </a>
                                            @endif
                                            @if(isset($berkas_pk['publikasi']))
                                                <a href="{{ asset('storage/' . $berkas_pk['publikasi']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    Publikasi
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <a href="{{ asset('storage/' . $pk->berkas_pendukung_surat_keputusan) }}" target="_blank"
                                            class="inline-block bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Lihat
                                        </a>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <form
                                            action="{{ route('verifikasi.proses', ['jenis' => 'pangkat', 'id' => $pk->id_pangkat]) }}"
                                            method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit" name="aksi" value="verifikasi"
                                                class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Verifikasi</button>
                                        </form>
                                        <form id="form_tolak_pangkat_{{ $pk->id_pangkat }}"
                                            action="{{ route('verifikasi.proses', ['jenis' => 'pangkat', 'id' => $pk->id_pangkat]) }}"
                                            method="POST" class="inline m-0">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="hidden" name="catatan" id="catatan_pangkat_{{ $pk->id_pangkat }}">
                                            <button type="button"
                                                onclick="tolakDenganCatatan('pangkat', '{{ $pk->id_pangkat }}')"
                                                class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-[#0F172A]">
                                    <h4 class="text-xl font-black uppercase tracking-wide">Tidak Ada Antrean</h4>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Antrean Surat Tugas -->
        <div class="mb-10 bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] overflow-hidden">
            <div
                class="bg-[#0F172A] text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-2 border-[#0F172A]">
                <span>Surat Tugas</span>
                <span
                    class="bg-[#F8F9FA] text-[#0F172A] px-3 py-1 rounded-md text-sm border-2 border-[#0F172A] font-black shadow-[2px_2px_0px_0px_#0F172A]">{{ $suratTugas->count() }}
                    Antrean</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FA] border-b-2 border-[#0F172A] text-[#0F172A] text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-2 border-[#0F172A]">Nama Dosen</th>
                            <th class="p-4 border-r-2 border-[#0F172A]">Perihal</th>
                            <th class="p-4 border-r-2 border-[#0F172A] text-center w-32">Berkas</th>
                            <th class="p-4 text-center w-64">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#0F172A] text-[#0F172A]">
                        @forelse($suratTugas as $st)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-2 border-[#0F172A]">{{ $st->pengguna->nama_pengguna }}</td>
                                <td class="p-4 border-r-2 border-[#0F172A] uppercase text-[#8B0000] font-black">
                                    {{ $st->perihal_kegiatan }}
                                </td>
                                <td class="p-4 border-r-2 border-[#0F172A] text-center">
                                    <a href="{{ asset('storage/' . $st->berkas_lampiran_pendukung) }}" target="_blank"
                                        class="inline-block bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                        Lihat
                                    </a>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <form
                                            action="{{ route('verifikasi.proses', ['jenis' => 'surat-tugas', 'id' => $st->id_surat_tugas]) }}"
                                            method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit" name="aksi" value="verifikasi"
                                                class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Verifikasi</button>
                                        </form>
                                        <form id="form_tolak_surat-tugas_{{ $st->id_surat_tugas }}"
                                            action="{{ route('verifikasi.proses', ['jenis' => 'surat-tugas', 'id' => $st->id_surat_tugas]) }}"
                                            method="POST" class="inline m-0">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="hidden" name="catatan"
                                                id="catatan_surat-tugas_{{ $st->id_surat_tugas }}">
                                            <button type="button"
                                                onclick="tolakDenganCatatan('surat-tugas', '{{ $st->id_surat_tugas }}')"
                                                class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-[#0F172A]">
                                    <h4 class="text-xl font-black uppercase tracking-wide">Tidak Ada Antrean</h4>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- SweetAlert Sukses & Tolak -->
    <script>
        function tolakDenganCatatan(jenis, id) {
            Swal.fire({
                title: 'TOLAK BERKAS',
                text: 'Masukkan alasan penolakan agar Dosen dapat memperbaikinya:',
                input: 'textarea',
                inputPlaceholder: 'Contoh: Berkas PDF buram, harap scan ulang...',
                showCancelButton: true,
                confirmButtonText: 'Tolak Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#0F172A',
                background: '#F8F9FA',
                color: '#0F172A',
                customClass: {
                    popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                    title: 'font-black uppercase tracking-tight text-2xl text-[#DC2626]',
                    input: 'border-2 border-[#0F172A] rounded-md p-3 font-bold focus:outline-none focus:bg-[#FFFDEB] transition-colors',
                    confirmButton: 'border-2 border-[#0F172A] bg-[#DC2626] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all',
                    cancelButton: 'border-2 border-[#0F172A] bg-[#0F172A] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mt-2 md:mt-0'
                },
                inputValidator: (value) => {
                    if (!value) {
                        return 'Catatan revisi WAJIB diisi!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('catatan_' + jenis + '_' + id).value = result.value;
                    document.getElementById('form_tolak_' + jenis + '_' + id).submit();
                }
            });
        }
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'BERHASIL!',
                    text: '{{ session("success") }}',
                    confirmButtonColor: '#059669',
                    background: '#F8F9FA',
                    color: '#0F172A',
                    customClass: {
                        popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                        title: 'font-black uppercase tracking-tight text-2xl text-[#059669]',
                        confirmButton: 'border-2 border-[#0F172A] bg-[#059669] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                    }
                });
            @endif
                    });
    </script>
@endsection