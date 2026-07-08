<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Kepegawaian Teknik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden text-[#0F172A]">

    <aside class="w-64 bg-white border-r-4 border-[#0F172A] flex flex-col justify-between hidden md:flex z-20">
        <div>
            <div class="p-6 border-b-4 border-[#0F172A] bg-[#8B0000] text-white">
                <h1 class="text-2xl font-black uppercase tracking-tight leading-none">
                    Fakultas<br>Teknik
                </h1>
            </div>

            <nav class="p-4 space-y-3 mt-2">
                <a href="{{ route('dashboard') }}"
                    class="block w-full {{ request()->routeIs('dashboard') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                    Beranda
                </a>

                <a href="{{ route('profil.index') }}"
                    class="block w-full {{ request()->routeIs('profil.index') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                    Profil Saya
                </a>

                {{-- Menu khusus Dosen --}}
                @if (session('active_role_name') == 'Dosen')
                    <div class="pt-4 border-t-2 border-[#0F172A] mt-4 space-y-3">
                        <p class="text-xs font-black text-gray-500 uppercase tracking-widest px-3">Menu Dosen</p>
                        <a href="{{ route('surat-tugas.index') }}"
                            class="block w-full {{ request()->routeIs('surat-tugas.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Surat Tugas
                        </a>

                        <a href="{{ route('kepangkatan.index') }}"
                            class="block w-full {{ request()->routeIs('kepangkatan.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Kepangkatan
                        </a>

                        <a href="{{ route('jabfung.index') }}"
                            class="block w-full {{ request()->routeIs('jabfung.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Jabatan Fungsional
                        </a>
                    </div>
                @endif

                {{-- Menu khusus Operator --}}
                @if (session('active_role_name') == 'Operator')
                    <div class="pt-4 border-t-2 border-[#0F172A] mt-4 space-y-3">
                        <p class="text-xs font-black text-gray-500 uppercase tracking-widest px-3">Aksi Operator</p>

                        <a href="{{ route('verifikasi.index') }}"
                            class="block w-full {{ request()->routeIs('verifikasi.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Verifikasi Berkas
                        </a>

                        <a href="{{ route('profil.direktori') }}"
                            class="block w-full {{ request()->routeIs('profil.direktori') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Direktori Pegawai
                        </a>

                        <a href="{{ route('biodata.index') }}"
                            class="block w-full {{ request()->routeIs('biodata.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Manajemen Data Diri
                        </a>
                    </div>
                @endif

                {{-- Menu khusus ADMIN --}}
                @if (session('active_role_name') == 'Admin')
                    <div class="pt-4 border-t-2 border-[#0F172A] mt-4 space-y-3">
                        <p class="text-xs font-black text-gray-500 uppercase tracking-widest px-3">Sistem Keamanan</p>

                        <a href="{{ route('pengguna.index') }}"
                            class="block w-full {{ request()->routeIs('pengguna.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Manajemen Pengguna
                        </a>

                        <a href="{{ route('log.index') }}"
                            class="block w-full {{ request()->routeIs('log.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Riwayat Aktivitas
                        </a>
                    </div>
                @endif

                {{-- Menu khusus Kajur --}}
                @if (session('active_role_name') == 'Pimpinan')
                    <div class="pt-4 border-t-2 border-[#0F172A] mt-4 space-y-3">
                        <p class="text-xs font-black text-gray-500 uppercase tracking-widest px-3">Ruang Pimpinan</p>
                        <a href="{{ route('persetujuan.index') }}"
                            class="block w-full {{ request()->routeIs('persetujuan.*') ? 'bg-[#8B0000] text-white' : 'bg-white text-[#0F172A]' }} border-2 border-[#0F172A] p-3 font-bold uppercase rounded-lg shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all text-center">
                            Persetujuan Dokumen
                        </a>
                    </div>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t-4 border-[#0F172A] bg-[#0F172A]">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-[#DC2626] text-white border-2 border-transparent p-3 font-black uppercase hover:bg-red-700 transition-colors">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative">
        <div class="absolute inset-0 opacity-10 pointer-events-none"
            style="background-image: radial-gradient(#0F172A 2px, transparent 2px); background-size: 24px 24px;"></div>

        <header class="bg-white border-b-4 border-[#0F172A] p-4 flex justify-between items-center sticky top-0 z-50">
            <div class="flex items-center gap-4">
                <button
                    class="md:hidden w-10 h-10 border-4 border-[#0F172A] bg-[#D97706] text-white shadow-[2px_2px_0px_0px_#0F172A] flex items-center justify-center font-bold">
                    ☰
                </button>
                <h2 class="text-xl md:text-3xl font-black uppercase text-[#8B0000] tracking-tight">@yield('header')
                </h2>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <a href="{{ route('profil.index') }}"
                        class="font-bold text-lg leading-tight hover:text-[#8B0000] transition-colors">{{ auth()->user()->nama_pengguna }}</a>

                    <div class="flex items-center justify-end gap-2 mt-1">
                        <!-- Role Aktif -->
                        <p
                            class="text-xs font-black text-gray-500 uppercase tracking-widest bg-gray-200 px-2 py-1 border-2 border-black">
                            {{ session('active_role_name', 'Belum Ada Peran') }}
                        </p>

                        <!-- Dropdown Ganti Peran-->
                        @if (auth()->user()->peran->count() > 1)
                            <div class="relative" x-data="{ openRole: false }">
                                <button @click="openRole = !openRole"
                                    class="bg-[#FFE66D] border-2 border-black px-2 py-1 text-xs font-black uppercase shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:translate-y-px hover:translate-x-px hover:shadow-none transition-all cursor-pointer">
                                    Switch
                                </button>
                                <!-- Menu Dropdown -->
                                <div x-show="openRole" @click.away="openRole = false" style="display: none;"
                                    class="absolute right-0 mt-1 w-48 bg-white border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] z-50">
                                    @foreach (auth()->user()->peran as $p)
                                        <a href="{{ route('switch.role', $p->id_peran) }}"
                                            class="block px-4 py-2 font-bold border-b-2 border-black hover:bg-[#4ECDC4] transition-colors {{ session('active_role_id') == $p->id_peran ? 'bg-[#FF6B6B] text-white' : '' }}">
                                            {{ $p->nama_peran }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Avatar Link -->
                <a href="{{ route('profil.index') }}"
                    class="w-[46px] h-[46px] bg-white border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all flex items-center justify-center text-lg font-black text-[#0F172A] uppercase overflow-hidden ml-2">
                    @if (auth()->user()->foto_profil)
                        <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                            class="w-full h-full object-cover">
                    @else
                        {{ substr(auth()->user()->nama_pengguna, 0, 2) }}
                    @endif
                </a>

                <!-- Lonceng Notifikasi -->
                <div class="relative inline-block text-left" x-data="{ openNotif: false }">
                    <button @click="openNotif = !openNotif"
                        class="relative bg-white border-4 border-black p-2 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all ml-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <!-- Badge Angka Merah -->
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span
                                class="absolute -top-3 -right-3 bg-[#FF6B6B] text-white border-2 border-black font-black text-xs px-2 py-0.5 z-10"
                                style="-webkit-text-stroke: 0.5px black;">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Isi Notifikasi -->
                    <div x-show="openNotif" @click.away="openNotif = false" style="display: none;"
                        class="absolute right-0 mt-4 w-80 bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] z-50">
                        <div class="bg-black text-white font-black p-2 uppercase text-center border-b-4 border-black">
                            Pemberitahuan Terbaru
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            @forelse(auth()->user()->notifications as $notifikasi)
                                @php
                                    $isDitolak =
                                        isset($notifikasi->data['status']) &&
                                        str_contains($notifikasi->data['status'], 'Ditolak');
                                    $hasCatatan = isset($notifikasi->data['catatan']) && $notifikasi->data['catatan'];
                                @endphp
                                <a href="{{ $notifikasi->data['url'] }}"
                                    class="block p-4 border-b-4 border-black transition-colors {{ $isDitolak ? 'bg-[#FFF0F0] hover:bg-[#FFE0E0]' : 'hover:bg-[#FFE66D]' }}">

                                    {{-- Status Badge --}}
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="text-xs font-black uppercase px-2 py-0.5 border-2 border-black {{ $isDitolak ? 'bg-[#FF6B6B] text-white' : 'bg-[#4ECDC4] text-black' }}">
                                            {{ $isDitolak ? '✕ DITOLAK' : '✓ DIPROSES' }}
                                        </span>
                                        <span class="text-xs text-gray-400 font-bold">
                                            {{ $notifikasi->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    {{-- Pesan Utama --}}
                                    <p class="font-bold text-sm">{{ $notifikasi->data['pesan'] }}</p>

                                    {{-- Catatan Revisi (hanya jika ditolak & ada catatan) --}}
                                    @if ($isDitolak && $hasCatatan)
                                        <div class="mt-2 bg-white border-2 border-black p-2 relative">
                                            <span
                                                class="absolute -top-2.5 left-2 bg-[#FFE66D] border border-black px-1 text-[10px] font-black uppercase">Catatan
                                                Operator:</span>
                                            <p class="text-xs font-bold text-red-700 mt-1">
                                                {{ $notifikasi->data['catatan'] }}
                                            </p>
                                        </div>
                                    @endif
                                </a>
                                @php $notifikasi->markAsRead(); @endphp
                            @empty
                                <div class="p-6 text-center font-bold text-gray-500 uppercase">
                                    Belum ada notifikasi.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-6 md:p-10 z-10">
            @yield('content')
        </div>
    </main>

</body>

</html>
