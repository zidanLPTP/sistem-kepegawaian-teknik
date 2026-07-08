@extends('layouts.app')
@section('title', 'Riwayat Jabfung')
@section('header', 'Jabatan Fungsional')

@section('content')
    <div class="animate__animated animate__fadeIn">
        <!-- Header Section -->
        <div
            class="flex flex-col md:flex-row justify-between items-center bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-xl p-6 shadow-[4px_4px_0px_0px_#0F172A] mb-8 gap-4">
            <div>
                <h3 class="text-2xl font-black uppercase tracking-tight">Riwayat Jabatan Fungsional</h3>
                <p class="font-bold text-gray-200 mt-1">Kelola pengajuan PAK dan Jabfung Anda.</p>
            </div>
            <a href="{{ route('jabfung.create') }}"
                class="bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all whitespace-nowrap">
                + Ajukan Jabfung
            </a>
        </div>

        <!-- Tabel Data -->
        <div class="bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div
                class="bg-black text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-4 border-black">
                <span>Data Jabatan Fungsional</span>
                <span
                    class="bg-[#FFE66D] text-black px-3 py-1 rounded-md text-sm border-2 border-black font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">{{ $riwayatJabfung->count() }}
                    Dokumen</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr
                            class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black w-16 text-center">No</th>
                            <th class="p-4 border-r-4 border-black">Jabatan Akademik</th>
                            <th class="p-4 border-r-4 border-black w-48 text-center">TMT</th>
                            <th class="p-4 border-r-4 border-black text-center w-32">Berkas SK</th>
                            <th class="p-4 border-r-4 border-black text-center w-40">Status</th>
                            <th class="p-4 text-center w-auto whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black text-black">
                        @forelse($riwayatJabfung as $index => $jab)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black text-center">{{ $index + 1 }}</td>
                                <td class="p-4 border-r-4 border-black uppercase text-lg">{{ $jab->nama_jabatan }}</td>
                                <td class="p-4 border-r-4 border-black text-center">
                                    @if($jab->terhitung_mulai_tanggal)
                                        {{ \Carbon\Carbon::parse($jab->terhitung_mulai_tanggal)->format('d M Y') }}
                                    @else
                                        <span class="text-xs text-gray-500 italic">Menunggu SK</span>
                                    @endif
                                </td>
                                <td class="p-4 border-r-4 border-black text-center">
                                    @php
                                        $berkas = json_decode($jab->berkas_pendukung_surat_keputusan, true);
                                    @endphp
                                    @if (is_array($berkas))
                                        <div class="flex flex-col gap-1 items-center">
                                            @if (isset($berkas['sk_cpns']))
                                                <a href="{{ asset('storage/' . $berkas['sk_cpns']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    SK CPNS
                                                </a>
                                            @endif
                                            @if (isset($berkas['sk_pns']))
                                                <a href="{{ asset('storage/' . $berkas['sk_pns']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    SK PNS
                                                </a>
                                            @endif
                                            @if (isset($berkas['pak']))
                                                <a href="{{ asset('storage/' . $berkas['pak']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    PAK
                                                </a>
                                            @endif
                                            @if (isset($berkas['publikasi']))
                                                <a href="{{ asset('storage/' . $berkas['publikasi']) }}" target="_blank"
                                                    class="inline-block w-full bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-2 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                    Publikasi
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <a href="{{ asset('storage/' . $jab->berkas_pendukung_surat_keputusan) }}"
                                            target="_blank"
                                            class="inline-block bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                            Lihat
                                        </a>
                                    @endif
                                </td>
                                <td class="p-4 border-r-4 border-black text-center">
                                    @if($jab->status_verifikasi == 'Draf')
                                        <span class="bg-gray-300 border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm uppercase">Draf</span>
                                    @elseif($jab->status_verifikasi == 'Diajukan')
                                        <span class="bg-[#D97706] border-2 border-[#0F172A] rounded-md text-white px-3 py-1 text-sm uppercase">Menunggu</span>
                                    @elseif($jab->status_verifikasi == 'Disetujui_Pimpinan')
                                        <span class="bg-[#059669] border-2 border-[#0F172A] rounded-md text-white px-3 py-1 text-sm uppercase">Disetujui</span>
                                    @elseif($jab->status_verifikasi == 'Ditolak')
                                        <span class="bg-[#DC2626] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm uppercase text-white font-black">Ditolak</span>
                                    @else
                                        <span class="bg-blue-300 border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm uppercase whitespace-nowrap">Proses Verifikasi</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    @if ($jab->status_verifikasi == 'Draf')
                                        <div class="flex flex-wrap justify-center items-center gap-2">
                                            <form action="{{ route('jabfung.ajukan', $jab->id_jabatan_fungsional) }}"
                                                method="POST" class="block m-0 form-ajukan">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">Ajukan</button>
                                            </form>
                                            <a href="{{ route('jabfung.edit', $jab->id_jabatan_fungsional) }}"
                                                class="bg-[#F59E0B] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all block">Edit</a>
                                            <form action="{{ route('jabfung.destroy', $jab->id_jabatan_fungsional) }}"
                                                method="POST" class="block m-0 form-hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">Hapus</button>
                                            </form>
                                        </div>
                                    @else
                                        <span
                                            class="inline-block bg-[#F8F9FA] border-2 border-gray-300 rounded-md px-3 py-1 text-gray-400 font-black text-xs uppercase cursor-not-allowed shadow-none">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-[#0F172A]">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="text-6xl mb-4">🗂️</div>
                                        <h4 class="text-xl font-black uppercase tracking-wide">Belum Ada Riwayat</h4>
                                        <p class="text-sm font-bold text-gray-500">Anda belum pernah mengajukan jabatan
                                            fungsional.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'BERHASIL!',
                    text: '{{ session('success') }}',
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
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'AKSES DITOLAK!',
                    text: '{{ session('error') }}',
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

            // Konfirmasi Ajukan
            document.querySelectorAll('.form-ajukan').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'AJUKAN VERIFIKASI?',
                        text: "Setelah diajukan, Anda tidak dapat mengubah atau menghapus data ini lagi.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'YA, AJUKAN!',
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

            // Konfirmasi Hapus
            document.querySelectorAll('.form-hapus').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'HAPUS DRAF?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'YA, HAPUS!',
                        cancelButtonText: 'BATAL',
                        background: '#F8F9FA',
                        color: '#0F172A',
                        confirmButtonColor: '#DC2626',
                        cancelButtonColor: '#0F172A',
                        customClass: {
                            popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                            title: 'font-black uppercase text-2xl text-[#DC2626]',
                            confirmButton: 'border-2 border-[#0F172A] bg-[#DC2626] text-white font-black uppercase rounded-lg px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all',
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
