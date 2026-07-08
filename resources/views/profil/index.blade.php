@extends('layouts.app')

@section('title', 'Profil Saya')
@section('header', 'Informasi Akun')

@section('content')
    <div class="animate__animated animate__fadeInUp max-w-7xl mx-auto space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A]">
            <div>
                <h2 class="text-2xl font-black text-[#0F172A] tracking-tight">
                    Informasi Data Diri
                </h2>
                <p class="text-gray-500 font-bold mt-1">
                    Selamat datang di portal manajemen data dosen Teknik
                </p>
            </div>
            <div>
                <a href="{{ route('profil.edit') }}"
                    class="bg-[#8B0000] text-white px-6 py-2.5 rounded-lg border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all font-black flex items-center gap-2 uppercase text-sm inline-flex">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    Update
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-[#D1FAE5] border-2 border-[#059669] text-[#059669] p-4 rounded-xl font-bold shadow-[4px_4px_0px_0px_#059669]">
                {{ session('success') }}
            </div>
        @endif

        <!-- Card 1: User Banner -->
        <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] p-8 relative flex flex-col md:flex-row items-center md:items-start gap-6">
            <!-- Border Kiri Merah -->
            <div class="absolute left-0 top-6 bottom-6 w-2 bg-[#8B0000] rounded-r-lg"></div>

            <!-- Avatar Dummy / Real -->
            <div class="w-24 h-24 shrink-0 bg-[#8B0000] rounded-full border-4 border-white shadow-[0_0_0_2px_#0F172A] flex items-center justify-center text-4xl font-black text-white uppercase relative ml-4 overflow-hidden">
                @if($user->foto_profil)
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" class="w-full h-full object-cover">
                @else
                    {{ substr($user->nama_pengguna, 0, 2) }}
                @endif
            </div>
            
            <div class="flex-1 text-center md:text-left mt-2 md:mt-0">
                <div class="inline-block bg-[#FEE2E2] text-[#8B0000] text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider mb-2 border border-[#8B0000]">
                    {{ $user->status_akun }}
                </div>
                <h2 class="text-2xl font-black text-[#0F172A] tracking-tight mb-1">
                    {{ $user->biodata->nama_lengkap ?? $user->nama_pengguna }}
                </h2>
                <div class="flex items-center justify-center md:justify-start gap-1 text-gray-500 font-bold text-sm mb-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Jurusan {{ $user->biodata->jurusan ?? '-' }}
                </div>
                <div class="flex flex-wrap justify-center md:justify-start items-center gap-4 text-sm font-bold text-gray-600">
                    <div><span class="text-[#8B0000] font-black">NIP:</span> {{ $user->biodata->nip ?? '-' }}</div>
                    <div><span class="text-[#8B0000] font-black">NIDN:</span> {{ $user->biodata->nidn ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Read Only Mode -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Data Identitas -->
            <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] p-6">
                <h3 class="font-black text-[#8B0000] uppercase flex items-center gap-2 mb-6 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    Data Identitas
                </h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                        <span class="text-xs text-gray-500 font-bold uppercase">NIP</span>
                        <span class="font-black text-[#0F172A] text-sm">{{ $user->biodata->nip ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                        <span class="text-xs text-gray-500 font-bold uppercase">NIDN</span>
                        <span class="font-black text-[#0F172A] text-sm">{{ $user->biodata->nidn ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                        <span class="text-xs text-gray-500 font-bold uppercase">Homebase</span>
                        <span class="font-black text-[#0F172A] text-sm">{{ $user->biodata->program_studi ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 font-bold uppercase">Tanggal Lahir</span>
                        <span class="font-black text-[#0F172A] text-sm">
                            {{ $user->biodata->tanggal_lahir ? \Carbon\Carbon::parse($user->biodata->tanggal_lahir)->format('d-m-Y') : '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kontak -->
            <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] p-6">
                <h3 class="font-black text-[#8B0000] uppercase flex items-center gap-2 mb-6 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    Kontak
                </h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                        <span class="text-xs text-gray-500 font-bold uppercase">No. HP</span>
                        <span class="font-black text-[#0F172A] text-sm">{{ $user->biodata->nomor_telepon ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 font-bold uppercase">HP Darurat</span>
                        <span class="font-black text-[#0F172A] text-sm">{{ $user->biodata->nomor_telepon_darurat ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection