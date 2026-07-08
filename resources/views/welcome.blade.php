<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kepegawaian Fakultas Teknik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
        }
    </style>
</head>

<body class="text-[#0F172A] overflow-x-hidden">
    <!-- Navbar -->
    <nav
        class="flex justify-between items-center p-6 border-b-4 border-[#0F172A] bg-white sticky top-0 z-50 shadow-[0px_4px_0px_0px_#0F172A]">
        <div class="flex items-center gap-4">
            <div
                class="w-12 h-12 bg-[#8B0000] border-3 border-[#0F172A] flex items-center justify-center font-black text-white text-xl shadow-[4px_4px_0px_0px_#0F172A]">
                FT</div>
            <h1 class="text-xl md:text-2xl font-black uppercase tracking-tight text-[#8B0000]">Kepegawaian<br>Fakultas
                Teknik</h1>
        </div>
        <a href="/login"
            class="bg-[#0F172A] text-white border-3 border-[#0F172A] font-black text-lg py-3 px-8 shadow-[6px_6px_0px_0px_rgba(15,23,42,0.3)] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase">
            Masuk Sistem
        </a>
    </nav>

    <!-- Hero Section -->
    <header
        class="px-6 py-24 md:py-32 bg-[#8B0000] border-b-4 border-[#0F172A] flex flex-col items-center text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none"
            style="background-image: radial-gradient(#ffffff 2px, transparent 2px); background-size: 24px 24px;"></div>

        <h2
            class="text-4xl md:text-6xl font-black uppercase mb-6 tracking-tighter leading-tight z-10 text-white shadow-sm">
            SDM Unggul, Rekayasa Berjaya.
        </h2>
        <p
            class="text-lg md:text-xl font-bold bg-[#F8F9FA] text-[#0F172A] border-3 border-[#0F172A] p-6 shadow-[8px_8px_0px_0px_#0F172A] max-w-4xl z-10 leading-relaxed mb-8">
            Pusat informasi dan layanan administrasi kepegawaian Fakultas Teknik yang profesional, transparan, dan
            terintegrasi untuk mendukung Tridharma Perguruan Tinggi.
        </p>

    </header>

    <!-- Statistik SDM -->
    <section class="p-6 md:p-16 bg-white border-b-4 border-[#0F172A]">
        <h2 class="text-3xl font-black uppercase mb-10 text-center text-[#8B0000]">Statistik Sistem Kepegawaian</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 max-w-7xl mx-auto">
            <div class="bg-[#F8F9FA] border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A] text-center">
                <h3 class="text-5xl font-black text-[#0F172A] mb-2">{{ $totalPengguna ?? 0 }}</h3>
                <p class="font-bold text-gray-700 uppercase tracking-wider text-sm">Total Pengguna Terdaftar</p>
            </div>
            <div class="bg-[#F8F9FA] border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A] text-center">
                <h3 class="text-5xl font-black text-[#0F172A] mb-2">{{ $totalSuratTugas ?? 0 }}</h3>
                <p class="font-bold text-gray-700 uppercase tracking-wider text-sm">Pengajuan Surat Tugas</p>
            </div>
            <div class="bg-[#F8F9FA] border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A] text-center">
                <h3 class="text-5xl font-black text-[#0F172A] mb-2">{{ $totalPangkat ?? 0 }}</h3>
                <p class="font-bold text-gray-700 uppercase tracking-wider text-sm">Pengajuan Kepangkatan</p>
            </div>
            <div class="bg-[#F8F9FA] border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A] text-center">
                <h3 class="text-5xl font-black text-[#0F172A] mb-2">{{ $totalJabfung ?? 0 }}</h3>
                <p class="font-bold text-gray-700 uppercase tracking-wider text-sm">Pengajuan Jabatan Fungsional</p>
            </div>
        </div>
    </section>

    <!-- Direktori Pegawai & Pusat Layanan -->
    <section class="p-6 md:p-16 grid grid-cols-1 md:grid-cols-2 gap-12 bg-[#F8F9FA] border-b-4 border-[#0F172A]">
        <div>
            <h2 class="text-3xl font-black uppercase mb-8 text-[#8B0000] border-b-4 border-[#0F172A] pb-4 inline-block">
                Lorem Ipsum Dolor</h2>
            <div class="space-y-6">
                <div
                    class="bg-white border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A] hover:-translate-y-1 transition-transform">
                    <h3 class="text-xl font-black uppercase mb-2">Consectetur Adipiscing</h3>
                    <p class="font-bold text-gray-700 mb-4 leading-relaxed">Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <a href="#"
                        class="inline-block bg-[#0F172A] text-white border-2 border-[#0F172A] px-6 py-3 font-black uppercase text-sm shadow-[4px_4px_0px_0px_rgba(15,23,42,0.3)]">Lorem
                        Ipsum</a>
                </div>
                <div
                    class="bg-white border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A] hover:-translate-y-1 transition-transform">
                    <h3 class="text-xl font-black uppercase mb-2">Sed Do Eiusmod</h3>
                    <p class="font-bold text-gray-700 mb-4 leading-relaxed">Ut enim ad minim veniam, quis nostrud
                        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <a href="#"
                        class="inline-block bg-[#0F172A] text-white border-2 border-[#0F172A] px-6 py-3 font-black uppercase text-sm shadow-[4px_4px_0px_0px_rgba(15,23,42,0.3)]">Dolor
                        Sit</a>
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-3xl font-black uppercase mb-8 text-[#8B0000] border-b-4 border-[#0F172A] pb-4 inline-block">
                Pellentesque Elit</h2>
            <div class="space-y-4 font-bold text-lg">
                <a href="#"
                    class="block bg-white border-3 border-[#0F172A] p-5 shadow-[4px_4px_0px_0px_#0F172A] hover:bg-[#D97706] hover:text-white transition-colors">
                    Lorem ipsum dolor sit amet</a>
                <a href="#"
                    class="block bg-white border-3 border-[#0F172A] p-5 shadow-[4px_4px_0px_0px_#0F172A] hover:bg-[#D97706] hover:text-white transition-colors">
                    Consectetur adipiscing elit sed</a>
                <a href="#"
                    class="block bg-white border-3 border-[#0F172A] p-5 shadow-[4px_4px_0px_0px_#0F172A] hover:bg-[#D97706] hover:text-white transition-colors">
                    Eiusmod tempor incididunt ut labore</a>
                <a href="#"
                    class="block bg-white border-3 border-[#0F172A] p-5 shadow-[4px_4px_0px_0px_#0F172A] hover:bg-[#D97706] hover:text-white transition-colors">
                    Magna aliqua ut enim ad minim</a>
            </div>
        </div>
    </section>

    <!--  Rekrutmen & Berita -->
    <section class="p-6 md:p-16 grid grid-cols-1 md:grid-cols-2 gap-12 bg-white border-b-4 border-[#0F172A]">
        <div>
            <h2 class="text-3xl font-black uppercase mb-8 text-[#8B0000] border-b-4 border-[#0F172A] pb-4 inline-block">
                Curabitur Auctor</h2>
            <div class="bg-[#F8F9FA] border-3 border-[#0F172A] p-6 shadow-[6px_6px_0px_0px_#0F172A]">
                <span
                    class="bg-[#059669] text-white px-3 py-1 font-black uppercase text-xs border-2 border-[#0F172A] mb-4 inline-block">Lorem
                    Ipsum</span>
                <h3 class="text-xl font-black uppercase mb-2">Suspendisse Potenti Nullam</h3>
                <p class="font-bold text-gray-700 leading-relaxed mb-4">Lorem ipsum dolor sit amet, consectetur
                    adipiscing elit. Praesent vel lacinia ante. Vestibulum sed magna quis nisl egestas tincidunt.</p>
                <a href="#" class="font-black text-[#8B0000] underline uppercase hover:text-[#0F172A]">Aliquam Quaerat
                    Voluptatem</a>
            </div>

            <div
                class="mt-8 border-3 border-[#0F172A] p-6 bg-[#0F172A] text-white shadow-[6px_6px_0px_0px_rgba(15,23,42,0.3)]">
                <p class="font-bold text-lg italic leading-relaxed">"Lorem ipsum dolor sit amet, consectetur
                    adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."</p>
                <p class="font-black uppercase mt-4 text-[#D97706]">- Lorem Ipsum Dolor</p>
            </div>
        </div>

        <div>
            <h2 class="text-3xl font-black uppercase mb-8 text-[#8B0000] border-b-4 border-[#0F172A] pb-4 inline-block">
                Vivamus Lacinia</h2>
            <div class="space-y-6">
                <div class="border-b-2 border-gray-300 pb-4">
                    <span class="text-sm font-black text-gray-500 uppercase">Lorem Ipsum</span>
                    <h3 class="text-lg font-black mt-1 hover:text-[#8B0000] cursor-pointer">Phasellus Faucibus
                        Scelerisque Eleifend</h3>
                    <p class="font-bold text-gray-600 mt-2 text-sm leading-relaxed">Lorem ipsum dolor sit amet,
                        consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus
                        diam...</p>
                </div>
                <div class="border-b-2 border-gray-300 pb-4">
                    <span class="text-sm font-black text-gray-500 uppercase">Lorem Ipsum</span>
                    <h3 class="text-lg font-black mt-1 hover:text-[#8B0000] cursor-pointer">Maecenas Aliquet Accumsan
                        Leo</h3>
                    <p class="font-bold text-gray-600 mt-2 text-sm leading-relaxed">Sed nisi. Nulla quis sem at nibh
                        elementum imperdiet. Duis sagittis ipsum. Praesent mauris. Fusce nec tellus sed augue...</p>
                </div>
                <div class="border-b-2 border-gray-300 pb-4">
                    <span class="text-sm font-black text-gray-500 uppercase">Lorem Ipsum</span>
                    <h3 class="text-lg font-black mt-1 hover:text-[#8B0000] cursor-pointer">Vestibulum Lacinia Arcu Eget
                        Nulla</h3>
                    <p class="font-bold text-gray-600 mt-2 text-sm leading-relaxed">Class aptent taciti sociosqu ad
                        litora torquent per conubia nostra, per inceptos himenaeos. Curabitur sodales ligula in
                        libero...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Hubungi Kami & Footer -->
    <footer class="bg-[#0F172A] text-white p-10 border-t-4 border-[#8B0000]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <h4 class="text-2xl font-black uppercase mb-4 text-[#D97706]">Lorem Ipsum</h4>
                <p class="font-bold mb-2">Lorem ipsum dolor sit amet</p>
                <p class="text-gray-300 mb-2">Consectetur adipiscing elit</p>
                <p class="text-gray-300 mb-2">Sed do eiusmod tempor</p>
                <p class="text-gray-300 mb-2">Incididunt ut labore et dolore</p>
            </div>
            <div>
                <h4 class="text-2xl font-black uppercase mb-4 text-[#D97706]">Dolor Sit Amet</h4>
                <ul class="space-y-2 font-bold text-gray-300">
                    <li><a href="#" class="hover:text-white hover:underline">Lorem ipsum dolor</a></li>
                    <li><a href="#" class="hover:text-white hover:underline">Consectetur adipiscing</a></li>
                    <li><a href="#" class="hover:text-white hover:underline">Sed do eiusmod</a></li>
                    <li><a href="#" class="hover:text-white hover:underline">Tempor incididunt</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-2xl font-black uppercase mb-4 text-[#D97706]">Consectetur Elit</h4>
                <p class="font-bold text-gray-300 leading-relaxed">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore
                    et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
                </p>
            </div>
        </div>
        <div class="text-center mt-12 pt-6 border-t border-gray-700">
            <p class="font-bold text-gray-400">© 2026 Lorem Ipsum. All Rights Reserved.</p>
        </div>
    </footer>

</body>

</html>