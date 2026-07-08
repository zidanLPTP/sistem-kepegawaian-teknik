@extends('layouts.app')

@section('title', 'Update Data Diri')
@section('header', 'Informasi Akun')

@section('content')
    <div class="animate__animated animate__fadeInUp max-w-7xl mx-auto space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A]">
            <div>
                <h2 class="text-2xl font-black text-[#0F172A] tracking-tight">
                    Update Data Diri
                </h2>
                <p class="text-gray-500 font-bold mt-1">
                    Perbarui nomor kontak Anda
                </p>
            </div>
            <div>
                <a href="{{ route('profil.index') }}"
                    class="bg-[#0F172A] text-white px-6 py-2.5 rounded-lg border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all font-black flex items-center gap-2 uppercase text-sm inline-flex">
                    Kembali
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-[#FEE2E2] border-2 border-[#DC2626] text-[#DC2626] p-4 rounded-xl font-bold shadow-[4px_4px_0px_0px_#DC2626]">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card 1: User Banner -->
        <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] p-8 relative flex flex-col md:flex-row items-center md:items-start gap-6">
            <!-- Border Kiri Merah -->
            <div class="absolute left-0 top-6 bottom-6 w-2 bg-[#8B0000] rounded-r-lg"></div>
            
            <div class="absolute top-8 right-8 bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1.5 rounded-lg border-2 border-gray-300 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Identitas tidak dapat diubah
            </div>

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

        <!-- Form Edit Mode -->
        <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] overflow-hidden">
            <div class="bg-[#8B0000] p-4 text-white flex justify-between items-center border-b-2 border-[#0F172A]">
                <h3 class="font-black uppercase flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Formulir Update Data Diri
                </h3>
                <div class="bg-[#6B0000] text-xs font-black px-3 py-1 rounded-full border border-[#0F172A]">
                    FT-UNRI / {{ date('Y') }}
                </div>
            </div>

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                
                <!-- Profile Picture Upload Section (AlpineJS for Preview) -->
                <div x-data="{ photoName: null, photoPreview: null }" class="flex flex-col items-center justify-center mb-8 pb-8 border-b-2 border-dashed border-gray-300">
                    <input type="file" name="foto_profil" id="foto_profil" class="hidden" accept="image/*"
                        x-ref="photo"
                        x-on:change="
                            photoName = $refs.photo.files[0].name;
                            const reader = new FileReader();
                            reader.onload = (e) => { photoPreview = e.target.result; };
                            reader.readAsDataURL($refs.photo.files[0]);
                        ">
                    
                    <label for="foto_profil" class="relative cursor-pointer group">
                        <!-- Current Profile Photo or Fallback -->
                        <div class="w-32 h-32 rounded-full border-4 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] flex items-center justify-center text-5xl font-black text-white uppercase bg-[#8B0000] overflow-hidden group-hover:opacity-75 transition-opacity">
                            <template x-if="!photoPreview">
                                @if($user->foto_profil)
                                    <img src="{{ asset('storage/' . $user->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    <span>{{ substr($user->nama_pengguna, 0, 2) }}</span>
                                @endif
                            </template>
                            <template x-if="photoPreview">
                                <span class="block w-full h-full bg-cover bg-no-repeat bg-center"
                                      x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                </span>
                            </template>
                        </div>
                        
                        <!-- Overlay Edit Icon -->
                        <div class="absolute bottom-0 right-0 bg-[#F59E0B] p-2 rounded-full border-2 border-[#0F172A] shadow-[2px_2px_0px_0px_#0F172A] group-hover:-translate-y-1 transition-transform">
                            <svg class="w-5 h-5 text-[#0F172A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </label>
                    
                    <p class="mt-4 text-xs font-black uppercase text-gray-500 tracking-widest text-center" x-text="photoName || 'Klik avatar untuk ubah foto'"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">NIP</label>
                        <input type="text" value="{{ $user->biodata->nip ?? '' }}" readonly
                            class="w-full p-3 rounded-lg border-2 border-transparent font-bold bg-gray-100 text-gray-400 focus:outline-none cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">NIDN</label>
                        <input type="text" value="{{ $user->biodata->nidn ?? '' }}" readonly
                            class="w-full p-3 rounded-lg border-2 border-transparent font-bold bg-gray-100 text-gray-400 focus:outline-none cursor-not-allowed">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Homebase / Program Studi</label>
                        <input type="text" value="{{ $user->biodata->program_studi ?? '' }}" readonly
                            class="w-full p-3 rounded-lg border-2 border-transparent font-bold bg-gray-100 text-gray-400 focus:outline-none cursor-not-allowed">
                    </div>
                </div>

                <div class="relative flex py-5 items-center mb-4">
                    <div class="flex-grow border-t-2 border-dashed border-gray-300"></div>
                    <span class="flex-shrink-0 mx-4 text-[#8B0000] text-xs font-black uppercase flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Data yang Dapat Diperbarui
                    </span>
                    <div class="flex-grow border-t-2 border-dashed border-gray-300"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- We submit these hidden so the validation passes or keep old values -->
                    <input type="hidden" name="nama_lengkap" value="{{ $user->biodata->nama_lengkap ?? $user->nama_pengguna }}">
                    <input type="hidden" name="jenis_kelamin" value="{{ $user->biodata->jenis_kelamin ?? 'Laki-laki' }}">
                    <input type="hidden" name="tanggal_lahir" value="{{ $user->biodata->tanggal_lahir ?? '' }}">

                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Tanggal Lahir</label>
                        <input type="date" value="{{ $user->biodata->tanggal_lahir ?? '' }}" readonly
                            class="w-full p-3 rounded-lg border-2 border-transparent font-bold bg-gray-100 text-gray-400 focus:outline-none cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->biodata->nomor_telepon ?? '') }}" required
                            class="w-full bg-[#F8F9FA] p-3 rounded-lg border-2 border-[#0F172A] shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">No. HP Darurat</label>
                        <input type="text" name="nomor_telepon_darurat" placeholder="Nomor kontak darurat (opsional)" value="{{ old('nomor_telepon_darurat', $user->biodata->nomor_telepon_darurat ?? '') }}"
                            class="w-full bg-[#F8F9FA] p-3 rounded-lg border-2 border-[#0F172A] shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] font-bold">
                    </div>
                </div>

                <div class="flex items-center justify-center mt-8 gap-4">
                    <a href="{{ route('profil.index') }}" 
                        class="bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg px-8 py-3 font-black uppercase shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg px-8 py-3 font-black uppercase shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
