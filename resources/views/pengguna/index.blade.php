@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header', 'Master Data')

@section('content')
    <div class="animate__animated animate__fadeIn">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-center bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-xl p-6 shadow-[4px_4px_0px_0px_#0F172A] mb-8 gap-4">
            <div>
                <h3 class="text-2xl font-black uppercase tracking-tight">Manajemen Akun & Role</h3>
                <p class="font-bold text-gray-200 mt-1">Atur data dosen, ubah kata sandi, dan berikan hak akses sistem.</p>
            </div>
            <a href="{{ route('pengguna.create') }}"
                class="bg-[#F8F9FA] text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all whitespace-nowrap">
                + Tambah Pengguna Baru
            </a>
        </div>

        <!-- Tabel Data -->
        <div class="bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div class="bg-black text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider border-b-4 border-black">
                <span>Daftar Pengguna Sistem</span>
                <span class="bg-[#FFE66D] text-black px-3 py-1 rounded-md text-sm border-2 border-black font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">{{ $pengguna->count() }} Akun</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-bold border-collapse">
                    <thead>
                        <tr class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black w-16 text-center">ID</th>
                            <th class="p-4 border-r-4 border-black">Nama Pengguna</th>
                            <th class="p-4 border-r-4 border-black text-center w-32">Status</th>
                            <th class="p-4 border-r-4 border-black w-64">Role / Peran Aktif</th>
                            <th class="p-4 text-center w-48">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black text-black">
                        @foreach($pengguna as $user)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black text-center text-gray-500 font-black">#{{ str_pad($user->id_pengguna, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="p-4 border-r-4 border-black font-black text-lg uppercase">{{ $user->nama_pengguna }}</td>
                                <td class="p-4 border-r-4 border-black text-center">
                                    @if($user->status_akun == 'Aktif')
                                        <span class="inline-block bg-[#059669] border-2 border-[#0F172A] rounded-md px-3 py-1 text-xs font-black uppercase text-white shadow-[2px_2px_0px_0px_#0F172A]">Aktif</span>
                                    @else
                                        <span class="inline-block bg-[#DC2626] border-2 border-[#0F172A] rounded-md px-3 py-1 text-xs font-black uppercase text-white shadow-[2px_2px_0px_0px_#0F172A]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="p-4 border-r-4 border-black">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse($user->peran as $role)
                                            <span class="inline-block bg-[#F8F9FA] border-2 border-[#0F172A] rounded-md px-2 py-1 text-xs font-black uppercase text-[#0F172A] shadow-[2px_2px_0px_0px_#0F172A]">
                                                {{ $role->nama_peran }}
                                            </span>
                                        @empty
                                            <span class="text-gray-400 italic text-sm">Belum ada role</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('pengguna.edit', $user->id_pengguna) }}"
                                            class="bg-[#F59E0B] text-[#0F172A] border-2 border-[#0F172A] rounded-md px-3 py-1.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all block">
                                            Edit
                                        </a>

                                        <form action="{{ route('pengguna.destroy', $user->id_pengguna) }}" method="POST"
                                            class="inline m-0 form-hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-[#DC2626] text-white border-2 border-[#0F172A] rounded-md px-3 py-1.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none transition-all">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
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
                    title: 'GAGAL!',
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

            // Konfirmasi Hapus
            document.querySelectorAll('.form-hapus').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'HAPUS AKUN?',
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