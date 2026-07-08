@extends('layouts.app')

@section('title', 'Direktori Pegawai')
@section('header', 'Direktori Pegawai')

@section('content')
<div class="animate__animated animate__fadeInUp">
    
    <!-- Filter & Search Section -->
    <div class="bg-white border-2 border-[#0F172A] rounded-xl p-6 shadow-[4px_4px_0px_0px_#0F172A] mb-8">
        <form action="{{ route('profil.direktori') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full md:w-1/3">
                <label for="search" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Pencarian Nama / NIP</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau NIP..."
                    class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2.5 font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors">
            </div>
            <div class="w-full md:w-1/4">
                <label for="role" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Filter Role</label>
                <select id="role" name="role" class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-2.5 font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors cursor-pointer">
                    <option value="Semua" {{ request('role') == 'Semua' ? 'selected' : '' }}>Semua Role</option>
                    @foreach($peranList as $p)
                        <option value="{{ $p->nama_peran }}" {{ request('role') == $p->nama_peran ? 'selected' : '' }}>{{ $p->nama_peran }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg px-6 py-2.5 font-black uppercase shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all">
                    Cari
                </button>
            </div>
            @if(request('search') || request('role'))
            <div>
                <a href="{{ route('profil.direktori') }}" class="inline-block bg-[#F8F9FA] text-[#DC2626] border-2 border-[#0F172A] rounded-lg px-6 py-2.5 font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all">
                    Reset
                </a>
            </div>
            @endif
        </form>
    </div>

    <!-- Data Pegawai -->
    <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] overflow-hidden">
        <div class="bg-[#0F172A] p-4 text-white flex justify-between items-center border-b-2 border-[#0F172A]">
            <h3 class="font-black uppercase flex items-center gap-2 tracking-widest">
                Daftar Pegawai
            </h3>
            <span class="bg-[#F8F9FA] text-[#0F172A] px-3 py-1 rounded-md text-sm border-2 border-[#0F172A] font-black shadow-[2px_2px_0px_0px_#0F172A]">{{ $pegawai->count() }} Orang</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FA] border-b-2 border-[#0F172A] text-[#0F172A] text-sm uppercase font-black tracking-wider">
                        <th class="p-4 border-r-2 border-[#0F172A] w-1/3">Identitas</th>
                        <th class="p-4 border-r-2 border-[#0F172A] w-1/4">Nomor Induk</th>
                        <th class="p-4 border-r-2 border-[#0F172A] w-1/4">Role / Peran</th>
                        <th class="p-4 border-r-2 border-[#0F172A]">Kontak</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-[#0F172A]">
                    @forelse($pegawai as $pgw)
                        <tr class="hover:bg-[#FFFDEB] transition-colors">
                            <td class="p-4 border-r-2 border-[#0F172A]">
                                <div class="font-black text-lg text-[#0F172A]">{{ $pgw->biodata->nama_lengkap ?? $pgw->nama_pengguna }}</div>
                                <div class="text-xs font-bold text-gray-500 mt-1 uppercase">{{ '@' . $pgw->nama_pengguna }} • {{ $pgw->biodata->program_studi ?? 'Belum ada prodi' }}</div>
                            </td>
                            <td class="p-4 border-r-2 border-[#0F172A]">
                                <div class="font-bold text-[#0F172A]"><span class="text-gray-500 text-xs uppercase">NIP:</span> {{ $pgw->biodata->nip ?? '-' }}</div>
                                @if(isset($pgw->biodata->nidn))
                                <div class="font-bold mt-1 text-[#0F172A]"><span class="text-gray-500 text-xs uppercase">NIDN:</span> {{ $pgw->biodata->nidn }}</div>
                                @endif
                            </td>
                            <td class="p-4 border-r-2 border-[#0F172A]">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($pgw->peran as $role)
                                        <span class="bg-[#F8F9FA] border-2 border-[#0F172A] text-xs font-black uppercase px-2 py-0.5 rounded-sm">
                                            {{ $role->nama_peran }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="p-4 border-r-2 border-[#0F172A] font-bold">
                                {{ $pgw->biodata->nomor_telepon ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-[#0F172A]">
                                <h4 class="text-xl font-black uppercase tracking-wide">Data tidak ditemukan</h4>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
