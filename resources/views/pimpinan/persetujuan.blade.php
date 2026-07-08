@extends('layouts.app')

@section('title', 'Persetujuan Pimpinan')
@section('header', 'Ruang Pimpinan')

@section('content')
    <div class="animate__animated animate__fadeIn">

        <!-- Header Pimpinan -->
        <div class="bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-xl p-6 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
            <h3 class="text-2xl font-black uppercase tracking-tight">Meja Persetujuan Final</h3>
            <p class="font-bold text-gray-200 mt-2">Seluruh dokumen di bawah ini telah 
                <span class="bg-[#F59E0B] text-[#0F172A] px-2 py-0.5 rounded-md border-2 border-[#0F172A] mx-1 inline-block text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A]">Lolos Verifikasi Operator</span>. 
                <br> Silakan berikan keputusan akhir Anda.
            </p>
        </div>

        <!-- Antrean Jabatan Fungsional -->
        <div class="mb-10 bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div class="bg-black text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-4 border-black">
                <span>Persetujuan Jabatan Fungsional</span>
                <span class="bg-[#FFE66D] text-black px-3 py-1 rounded-md text-sm border-2 border-black font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">{{ $jabfung->count() }} Berkas</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black">Pemohon</th>
                            <th class="p-4 border-r-4 border-black">Usulan Jabatan</th>
                            <th class="p-4 border-r-4 border-black text-center w-32">Berkas</th>
                            <th class="p-4 text-center w-64">Keputusan Final</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black text-black">
                        @forelse($jabfung as $jf)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black">{{ $jf->pengguna->nama_pengguna }}</td>
                                <td class="p-4 border-r-4 border-black uppercase text-[#8B0000] font-black">{{ $jf->nama_jabatan }}</td>
                                <td class="p-4 border-r-4 border-black text-center">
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
                                    <form action="{{ route('persetujuan.proses', ['jenis' => 'jabfung', 'id' => $jf->id_jabatan_fungsional]) }}"
                                        method="POST" class="flex justify-center items-center gap-2 m-0">
                                        @csrf
                                        <button type="submit" name="aksi" value="setuju"
                                            class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Setujui</button>
                                        <button type="submit" name="aksi" value="tolak"
                                            class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Tolak</button>
                                    </form>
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
        <div class="mb-10 bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div class="bg-black text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-4 border-black">
                <span>Persetujuan Pangkat / Golongan</span>
                <span class="bg-[#FFE66D] text-black px-3 py-1 rounded-md text-sm border-2 border-black font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">{{ $pangkat->count() }} Berkas</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black">Pemohon</th>
                            <th class="p-4 border-r-4 border-black">Usulan Pangkat</th>
                            <th class="p-4 border-r-4 border-black text-center w-32">Berkas</th>
                            <th class="p-4 text-center w-64">Keputusan Final</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black text-black">
                        @forelse($pangkat as $pk)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black">{{ $pk->pengguna->nama_pengguna }}</td>
                                <td class="p-4 border-r-4 border-black uppercase text-[#8B0000] font-black">
                                    {{ $pk->nama_pangkat }} ({{ $pk->golongan_ruang }})
                                </td>
                                <td class="p-4 border-r-4 border-black text-center">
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
                                    <form action="{{ route('persetujuan.proses', ['jenis' => 'pangkat', 'id' => $pk->id_pangkat]) }}"
                                        method="POST" class="flex justify-center items-center gap-2 m-0">
                                        @csrf
                                        <button type="submit" name="aksi" value="setuju"
                                            class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Setujui</button>
                                        <button type="submit" name="aksi" value="tolak"
                                            class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Tolak</button>
                                    </form>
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
        <div class="mb-10 bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div class="bg-black text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-4 border-black">
                <span>Persetujuan Surat Tugas</span>
                <span class="bg-[#FFE66D] text-black px-3 py-1 rounded-md text-sm border-2 border-black font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">{{ $suratTugas->count() }} Berkas</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black">Pemohon</th>
                            <th class="p-4 border-r-4 border-black">Perihal Kegiatan</th>
                            <th class="p-4 border-r-4 border-black text-center w-32">Berkas</th>
                            <th class="p-4 text-center w-64">Keputusan Final</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black text-black">
                        @forelse($suratTugas as $st)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black">{{ $st->pengguna->nama_pengguna }}</td>
                                <td class="p-4 border-r-4 border-black uppercase text-[#8B0000] font-black">{{ $st->perihal_kegiatan }}</td>
                                <td class="p-4 border-r-4 border-black text-center">
                                    <a href="{{ asset('storage/' . $st->berkas_lampiran_pendukung) }}" target="_blank"
                                        class="inline-block bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                        Lihat
                                    </a>
                                </td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('persetujuan.proses', ['jenis' => 'surat-tugas', 'id' => $st->id_surat_tugas]) }}"
                                        method="POST" class="flex justify-center items-center gap-2 m-0">
                                        @csrf
                                        <button type="submit" name="aksi" value="setuju"
                                            class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Setujui</button>
                                        <button type="submit" name="aksi" value="tolak"
                                            class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Tolak</button>
                                    </form>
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

    <!-- SweetAlert Sukses -->
    <script>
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