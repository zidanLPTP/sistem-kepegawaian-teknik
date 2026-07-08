@extends('layouts.app')

@section('title', 'Daftar Surat Tugas')
@section('header', 'Surat Tugas')

@section('content')
    <div class="animate__animated animate__fadeIn">

        <!-- Header  -->
        <div class="flex flex-col md:flex-row justify-between items-center bg-white border-2 border-[#0F172A] rounded-xl p-6 shadow-[4px_4px_0px_0px_#0F172A] mb-8 gap-4">
            <div>
                <h3 class="text-2xl font-black uppercase tracking-tight text-[#8B0000]">Riwayat Pengajuan</h3>
                <p class="font-bold text-[#0F172A]">Kelola dan pantau status surat tugas Anda di sini.</p>
            </div>

            <a href="{{ route('surat-tugas.create') }}"
                class="bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black uppercase px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all whitespace-nowrap">
                + Buat Pengajuan Baru
            </a>
        </div>

        <!-- Tabel Data  -->
        <div class="bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div class="bg-black text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-4 border-black">
                <span>Data Pengajuan Saya</span>
                <span class="bg-[#FFE66D] text-black px-3 py-1 rounded-md text-sm border-2 border-black font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">{{ $suratTugas->count() }} Dokumen</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black w-16 text-center">No</th>
                            <th class="p-4 border-r-4 border-black">Perihal Kegiatan</th>
                            <th class="p-4 border-r-4 border-black w-40">Tanggal Pelaksanaan</th>
                            <th class="p-4 border-r-4 border-black w-32 text-center">Durasi</th>
                            <th class="p-4 border-r-4 border-black text-center w-52">Status</th>
                            <th class="p-4 text-center w-auto whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black text-black">
                        @forelse($suratTugas as $index => $surat)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black text-center">{{ $index + 1 }}</td>
                                <td class="p-4 border-r-4 border-black">{{ $surat->perihal_kegiatan }}</td>
                                <td class="p-4 border-r-4 border-black">
                                    {{ \Carbon\Carbon::parse($surat->tanggal_mulai_pelaksanaan)->format('d M Y') }} - <br>
                                    {{ \Carbon\Carbon::parse($surat->tanggal_selesai_pelaksanaan)->format('d M Y') }}
                                </td>
                                <td class="p-4 border-r-4 border-black text-center">{{ $surat->jumlah_lama_hari }} Hari</td>
                                <td class="p-4 border-r-4 border-black text-center">
                                    @if($surat->status_persetujuan == 'Draf')
                                        <span class="bg-gray-300 border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm uppercase">Draf</span>
                                    @elseif($surat->status_persetujuan == 'Diajukan')
                                        <span class="bg-[#D97706] border-2 border-[#0F172A] rounded-md text-white px-3 py-1 text-sm uppercase">Menunggu</span>
                                    @elseif($surat->status_persetujuan == 'Disetujui_Pimpinan')
                                        <span class="bg-[#059669] border-2 border-[#0F172A] rounded-md text-white px-3 py-1 text-sm uppercase">Disetujui</span>
                                    @elseif($surat->status_persetujuan == 'Ditolak')
                                        <span class="bg-[#DC2626] border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm uppercase text-white font-black">Ditolak</span>
                                    @else
                                        <span class="bg-blue-300 border-2 border-[#0F172A] rounded-md px-3 py-1 text-sm uppercase whitespace-nowrap">Proses Verifikasi</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    @if($surat->status_persetujuan == 'Draf')
                                        <div class="flex justify-center items-center gap-2">
                                            <form action="{{ route('surat-tugas.ajukan', $surat->id_surat_tugas) }}" method="POST"
                                                class="block m-0 form-ajukan">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-[#059669] text-white border-2 border-[#0F172A] rounded-md px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all">Ajukan</button>
                                            </form>
                                            <a href="{{ route('surat-tugas.edit', $surat->id_surat_tugas) }}"
                                                class="bg-[#D97706] text-white border-2 border-[#0F172A] rounded-md px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all block">Edit</a>
                                            <form action="{{ route('surat-tugas.destroy', $surat->id_surat_tugas) }}" method="POST"
                                                class="block m-0 form-hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all">Hapus</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 font-black text-xs uppercase">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center bg-gray-50 border-b-4 border-black">
                                    <div class="flex flex-col items-center justify-center opacity-50">
                                        <div class="text-6xl mb-4">🗂️</div>
                                        <h4 class="text-xl font-black uppercase">Belum Ada Pengajuan</h4>
                                        <p class="font-bold">Anda belum pernah mengajukan surat tugas.</p>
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

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'AKSES DITOLAK!',
                    text: '{{ session("error") }}',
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
                form.addEventListener('submit', function (e) {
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
                form.addEventListener('submit', function (e) {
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
