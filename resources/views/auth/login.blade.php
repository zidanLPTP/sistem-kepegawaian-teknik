<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kepegawaian Fakultas Teknik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
            background-image: radial-gradient(#0F172A 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6 text-[#0F172A]">

    <div
        class="bg-white border-4 border-[#0F172A] p-8 md:p-12 w-full max-w-md shadow-[12px_12px_0px_0px_#0F172A] animate__animated animate__fadeIn">

        <div class="flex justify-center mb-6">
            <img src="{{ asset('assets/image/logo.png') }}" alt="Logo UNRI" class="w-50">
        </div>

        <h2 class="text-lg font-bold mb-2 text-[#0F172A] text-center">Sistem Informasi
            Kepegawaian</h2>
        <!-- <p class="text-center font-bold text-gray-600 mb-8">Sistem Informasi Kepegawaian</p> -->

        <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="nama_pengguna" class="block text-lg font-bold mb-2 text-[#0F172A]">Nama Pengguna</label>
                <input type="text" id="nama_pengguna" name="nama_pengguna" required autocomplete="off"
                    class="w-full bg-[#F8F9FA] border-3 border-[#0F172A] p-4 text-lg font-bold text-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] focus:outline-none focus:translate-y-1 focus:translate-x-1 focus:shadow-none transition-all">
            </div>

            <div>
                <label for="kata_sandi" class="block text-lg font-bold mb-2 text-[#0F172A]">Kata Sandi</label>
                <input type="password" id="kata_sandi" name="kata_sandi" required
                    class="w-full bg-[#F8F9FA] border-3 border-[#0F172A] p-4 text-lg font-bold text-[#0F172A] shadow-[4px_4px_0px_0px_#0F172A] focus:outline-none focus:translate-y-1 focus:translate-x-1 focus:shadow-none transition-all">
            </div>

            <button type="submit"
                class="w-full bg-[#8B0000] text-white border-4 border-[#0F172A] font-black text-xl py-4 shadow-[6px_6px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase mt-6">
                Masuk Sistem
            </button>
        </form>

        <div class="mt-8 text-center border-t-2 border-gray-200 pt-6">
            <a href="/"
                class="font-bold text-gray-600 hover:text-[#8B0000] transition-colors underline uppercase text-sm">Kembali
                ke Beranda</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'GAGAL MASUK',
                    text: '{{ $errors->first() }}',
                    confirmButtonText: 'COBA LAGI',
                    confirmButtonColor: '#8B0000',
                    background: '#F8F9FA',
                    color: '#0F172A',
                    customClass: {
                        popup: 'border-4 border-[#0F172A] shadow-[8px_8px_0px_0px_#0F172A] rounded-none',
                        title: 'font-black uppercase tracking-tight text-2xl text-[#8B0000]',
                        htmlContainer: 'font-bold text-base text-[#0F172A]',
                        confirmButton: 'border-3 border-[#0F172A] bg-[#8B0000] text-white font-black uppercase rounded-none px-6 py-3 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                    }
                });
            @endif
        });
    </script>
</body>

</html>