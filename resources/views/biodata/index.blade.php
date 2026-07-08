@extends('layouts.app')

@section('title', 'Manajemen Data Diri')
@section('header', 'Data Diri Pegawai')

@section('content')
<div class="animate__animated animate__fadeInUp max-w-7xl mx-auto space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
        <div>
            <h2 class="text-2xl font-black text-black tracking-tight uppercase">
                Manajemen Data Diri
            </h2>
            <p class="text-gray-600 font-bold mt-1">
                Kelola profil, NIP, dan NIDN seluruh pegawai (Khusus Operator)
            </p>
        </div>
        <div>
            <a href="{{ route('biodata.create') }}"
                class="bg-[#8B0000] text-white px-6 py-3 rounded-lg border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all font-black flex items-center gap-2 uppercase">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                Tambah Data Diri
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-[#059669] border-2 border-[#0F172A] text-white p-4 rounded-xl font-black uppercase shadow-[4px_4px_0px_0px_#0F172A] flex items-center gap-3">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] overflow-hidden">
        <div class="bg-[#0F172A] p-4 text-white flex justify-between items-center border-b-2 border-[#0F172A]">
            <h3 class="font-black uppercase flex items-center gap-2 tracking-widest">
                Daftar Pegawai & Biodata
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FA] border-b-2 border-[#0F172A] text-[#0F172A]">
                        <th class="p-4 border-r-2 border-[#0F172A] font-black uppercase tracking-wider w-16">No</th>
                        <th class="p-4 border-r-2 border-[#0F172A] font-black uppercase tracking-wider">Nama Lengkap</th>
                        <th class="p-4 border-r-2 border-[#0F172A] font-black uppercase tracking-wider">NIP / NIDN</th>
                        <th class="p-4 border-r-2 border-[#0F172A] font-black uppercase tracking-wider w-16 text-center">L/P</th>
                        <th class="p-4 border-r-2 border-[#0F172A] font-black uppercase tracking-wider w-32">Kontak</th>
                        <th class="p-4 font-black uppercase tracking-wider text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-[#0F172A]">
                    @forelse ($biodata as $index => $b)
                        <tr class="hover:bg-[#FFFDEB] transition-colors group">
                            <td class="p-4 border-r-2 border-[#0F172A] font-bold text-gray-500 text-center">{{ $index + 1 }}</td>
                            <td class="p-4 border-r-2 border-[#0F172A]">
                                <p class="font-black text-lg text-black">{{ $b->nama_lengkap }}</p>
                                <p class="text-xs font-bold text-gray-500 uppercase">Akun: {{ $b->pengguna->nama_pengguna ?? 'Terhapus' }}</p>
                            </td>
                            <td class="p-4 border-r-2 border-[#0F172A]">
                                <p class="font-bold text-black"><span class="text-gray-500 text-xs">NIP:</span> {{ $b->nip ?? '-' }}</p>
                                <p class="font-bold text-black"><span class="text-gray-500 text-xs">NIDN:</span> {{ $b->nidn ?? '-' }}</p>
                            </td>
                            <td class="p-4 border-r-2 border-[#0F172A] font-bold text-center">{{ $b->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}</td>
                            <td class="p-4 border-r-2 border-[#0F172A] font-bold">{{ $b->nomor_telepon }}</td>
                            <td class="p-4 text-center">
                                @if($b->id_pengguna != auth()->id())
                                <div class="flex items-center justify-center gap-2 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                                    <!-- Edit -->
                                    <a href="{{ route('biodata.edit', $b->id_biodata) }}"
                                        class="bg-[#D97706] text-white p-2 border-2 border-[#0F172A] rounded shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-px hover:translate-x-px hover:shadow-none transition-all" title="Edit Data">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('biodata.destroy', $b->id_biodata) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data diri ini secara permanen? Akun login tidak akan terhapus.');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-[#DC2626] text-white p-2 border-2 border-[#0F172A] rounded shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-px hover:translate-x-px hover:shadow-none transition-all" title="Hapus Data">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-[10px] font-black uppercase text-gray-400 border-2 border-gray-200 px-2 py-1 rounded cursor-not-allowed">Hanya Admin</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500 font-bold uppercase tracking-widest">
                                Belum ada data diri pegawai yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
