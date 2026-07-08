@extends('layouts.app')

@section('title', 'Tambah Data Diri')
@section('header', 'Data Diri Pegawai')

@section('content')
<div class="animate__animated animate__fadeInUp max-w-7xl mx-auto space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A]">
        <div>
            <h2 class="text-2xl font-black text-black tracking-tight uppercase">
                Tambah Data Diri
            </h2>
            <p class="text-gray-600 font-bold mt-1">
                Lengkapi biodata untuk akun yang telah terdaftar
            </p>
        </div>
        <div>
            <a href="{{ route('biodata.index') }}"
                class="bg-white text-[#0F172A] px-6 py-3 rounded-lg border-2 border-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all font-black flex items-center gap-2 uppercase">
                Kembali
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-[#DC2626] border-2 border-[#0F172A] text-white p-4 rounded-xl font-black shadow-[4px_4px_0px_0px_#0F172A]">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Data -->
    <div class="bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
        <div class="bg-[#0F172A] p-4 text-white flex justify-between items-center border-b-2 border-[#0F172A]">
            <h3 class="font-black uppercase tracking-widest flex items-center gap-2">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Formulir Tambah Biodata
            </h3>
        </div>

        <form action="{{ route('biodata.store') }}" method="POST" class="p-8">
            @csrf
            
            <!-- Memilih Akun (Penting) -->
            <div class="mb-8 p-6 bg-[#F8F9FA] border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-lg">
                <label class="block text-sm font-black uppercase tracking-widest text-black mb-2">Tautkan ke Akun <span class="text-red-500">*</span></label>
                <select name="id_pengguna" required class="w-full bg-white p-4 rounded border-4 border-black font-bold focus:outline-none focus:ring-4 focus:ring-[#FFE66D] cursor-pointer">
                    <option value="" disabled selected>-- Pilih Akun Pengguna (Yang Belum Punya Biodata) --</option>
                    @foreach($penggunaTersedia as $p)
                        <option value="{{ $p->id_pengguna }}" {{ old('id_pengguna') == $p->id_pengguna ? 'selected' : '' }}>
                            {{ $p->nama_pengguna }}
                        </option>
                    @endforeach
                </select>
                @if($penggunaTersedia->isEmpty())
                    <p class="text-sm font-bold text-red-600 mt-2">Semua akun saat ini sudah memiliki data diri.</p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Kiri: Data Akademik -->
                <div class="space-y-6">
                    <h4 class="font-black uppercase text-[#8B0000] border-b-2 border-[#8B0000] pb-2 inline-block">Data Akademik</h4>
                    
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">NIP <span class="text-red-500">*</span></label>
                        <input type="text" name="nip" value="{{ old('nip') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                        <p class="text-[10px] text-gray-400 mt-1">Isi "-" jika belum ada</p>
                    </div>
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">NIDN <span class="text-red-500">*</span></label>
                        <input type="text" name="nidn" value="{{ old('nidn') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                        <p class="text-[10px] text-gray-400 mt-1">Isi "-" jika belum ada</p>
                    </div>
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">Jurusan <span class="text-red-500">*</span></label>
                        <input type="text" name="jurusan" value="{{ old('jurusan') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">Homebase / Program Studi <span class="text-red-500">*</span></label>
                        <input type="text" name="program_studi" value="{{ old('program_studi') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                    </div>
                </div>

                <!-- Kanan: Identitas Pribadi -->
                <div class="space-y-6">
                    <h4 class="font-black uppercase text-[#8B0000] border-b-2 border-[#8B0000] pb-2 inline-block">Identitas Pribadi</h4>
                    
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">Nama Lengkap (Beserta Gelar) <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <div class="flex gap-4">
                            <label class="flex-1 flex items-center gap-2 p-3 border-2 border-[#0F172A] rounded font-bold cursor-pointer hover:bg-[#F8F9FA] transition-colors">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }} required class="w-4 h-4 text-black focus:ring-black">
                                Laki-laki
                            </label>
                            <label class="flex-1 flex items-center gap-2 p-3 border-2 border-[#0F172A] rounded font-bold cursor-pointer hover:bg-[#F8F9FA] transition-colors">
                                <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }} required class="w-4 h-4 text-black focus:ring-black">
                                Perempuan
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">No. HP <span class="text-red-500">*</span></label>
                            <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-widest text-gray-500 mb-1">No. HP Darurat</label>
                            <input type="text" name="nomor_telepon_darurat" value="{{ old('nomor_telepon_darurat') }}" class="w-full bg-white p-3 rounded border-2 border-[#0F172A] font-bold focus:outline-none focus:bg-[#FFFDEB]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end border-t-2 border-[#0F172A] pt-6">
                <button type="submit"
                    class="bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg px-8 py-3 font-black uppercase shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Data Diri
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
