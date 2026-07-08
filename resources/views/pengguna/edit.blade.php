@extends('layouts.app')

@section('title', 'Edit Data Pengguna')
@section('header', 'Master Data')

@section('content')
    <div class="animate__animated animate__fadeInUp max-w-2xl mx-auto">

        <a href="{{ route('pengguna.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A]">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Edit Akun: <span
                    class="text-[#8B0000]">{{ $pengguna->nama_pengguna }}</span></h3>

            <form action="{{ route('pengguna.update', $pengguna->id_pengguna) }}" method="POST"
                class="space-y-6 text-[#0F172A] form-simpan">
                @csrf
                @method('PUT')

                <!-- Hidden input untuk mempertahankan data status_akun dan peran yang sudah ada -->
                <input type="hidden" name="status_akun" value="{{ $pengguna->status_akun }}">
                @foreach($peranAktif as $roleId)
                    <input type="hidden" name="peran[]" value="{{ $roleId }}">
                @endforeach

                <div>
                    <label for="nama_pengguna" class="block text-lg font-bold mb-2 uppercase">Nama Pengguna</label>
                    <input type="text" id="nama_pengguna" name="nama_pengguna" value="{{ $pengguna->nama_pengguna }}"
                        required
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-lg font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors">
                </div>

                <div class="bg-[#FFFDEB] border-l-4 border-[#F59E0B] rounded-r-lg p-4 font-bold text-[#0F172A]">
                    Kosongkan kata sandi jika tidak ingin mengubahnya.
                </div>

                <div>
                    <label for="kata_sandi" class="block text-lg font-bold mb-2 uppercase">Ganti Kata Sandi
                        (Opsional)</label>
                    <input type="password" id="kata_sandi" name="kata_sandi"
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-lg font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors">
                </div>

                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-xl py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase mt-8 tracking-wider">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'INPUT TIDAK VALID!',
                    html: '<ul class="text-left font-bold pl-4 text-[#DC2626]">@foreach($errors->all() as $error) <li class="list-disc">{{ $error }}</li> @endforeach</ul>',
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

            // Konfirmasi Simpan
            document.querySelectorAll('.form-simpan').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'SIMPAN PERUBAHAN?',
                        text: "Pastikan data yang Anda ubah sudah benar.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'YA, SIMPAN!',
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
        });
    </script>
@endsection