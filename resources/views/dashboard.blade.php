@extends('layouts.app')

@section('title', 'Beranda Utama')
@section('header', 'Dashboard Pusat')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="animate__animated animate__fadeIn animate__faster">

        <!-- Bagian Atas -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- Welcome Card -->
            <div class="lg:col-span-2 bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A] relative flex flex-col justify-center">
                <div class="absolute -top-4 -right-4 bg-[#D97706] text-white border-2 border-[#0F172A] rounded-lg px-6 py-2 font-black uppercase shadow-[2px_2px_0px_0px_#0F172A] rotate-2 text-sm tracking-wider">
                    {{ session('active_role_name', 'Role') }}
                </div>

                <h3 class="text-3xl md:text-5xl font-black uppercase mb-3 tracking-tight text-[#8B0000]">
                    Halo, {{ explode(' ', auth()->user()->nama_pengguna)[0] }}! 
                </h3>
                <p class="font-bold text-lg md:text-xl text-[#0F172A] mb-4 leading-relaxed">
                    Karya dan dedikasimu membentuk masa depan bangsa. Sistem mendeteksi total <span class="bg-[#059669] text-white px-2 py-1 border-2 border-[#0F172A] font-black">{{ $totalSuratTugas + $totalPangkat + $totalJabfung }} Dokumen</span> dalam riwayatmu.
                </p>

            </div>

            <!-- Profil Karir Saat Ini -->
            <div class="bg-[#F8F9FA] border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] flex flex-col overflow-hidden">
                <div class="bg-[#8B0000] text-white font-black p-4 uppercase text-lg text-center border-b-2 border-[#0F172A] tracking-wider">
                    Status Karir Anda
                </div>
                <div class="p-6 flex-1 flex flex-col justify-center space-y-6">
                    <!-- Jabfung -->
                    <div class="text-center">
                        <p class="font-bold text-xs text-gray-500 uppercase tracking-widest mb-2">Jabatan Fungsional</p>
                        <h4 class="text-xl md:text-2xl font-black uppercase bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg inline-block px-5 py-2 shadow-[2px_2px_0px_0px_#0F172A]">
                            {{ $jabfungSekarang ? $jabfungSekarang->nama_jabatan : 'BELUM ADA' }}
                        </h4>
                    </div>
                    <!-- Pangkat -->
                    <div class="text-center">
                        <p class="font-bold text-xs text-gray-500 uppercase tracking-widest mb-2">Pangkat / Golongan</p>
                        <h4 class="text-xl md:text-2xl font-black uppercase bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg inline-block px-5 py-2 shadow-[2px_2px_0px_0px_#0F172A]">
                            @if($pangkatSekarang)
                                {{ $pangkatSekarang->nama_pangkat }} ({{ $pangkatSekarang->golongan_ruang }})
                            @else
                                CPNS / BARU
                            @endif
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

            <!-- Tabel Aktivitas -->
            <div class="lg:col-span-2 bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] flex flex-col overflow-hidden">
                <div class="bg-[#0F172A] text-white font-black p-4 uppercase text-lg flex justify-between items-center tracking-wider">
                    <span>Aktivitas Terakhir</span>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left font-bold border-collapse">
                        <thead>
                            <tr class="bg-[#F8F9FA] border-b-2 border-[#0F172A] text-base text-[#0F172A]">
                                <th class="p-4 border-r-2 border-[#0F172A] whitespace-nowrap">ID</th>
                                <th class="p-4 border-r-2 border-[#0F172A]">Kategori</th>
                                <th class="p-4 border-r-2 border-[#0F172A]">Tanggal</th>
                                <th class="p-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aktivitasTerbaru as $aktivitas)
                                <tr class="border-b-2 border-[#0F172A] hover:bg-[#F1F5F9] transition-colors text-[#0F172A] last:border-b-0">
                                    <td class="p-4 border-r-2 border-[#0F172A] font-black">{{ $aktivitas->id_tampil }}</td>
                                    <td class="p-4 border-r-2 border-[#0F172A] uppercase">{{ $aktivitas->jenis }}</td>
                                    <td class="p-4 border-r-2 border-[#0F172A]">
                                        {{ \Carbon\Carbon::parse($aktivitas->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="p-4 text-center">
                                        @if($aktivitas->status == 'Draf' || $aktivitas->status == 'Diajukan' || $aktivitas->status == 'Diverifikasi_Operator')
                                            <span class="bg-[#D97706] border-2 border-[#0F172A] rounded-md px-4 py-1.5 text-xs uppercase text-white font-black shadow-[2px_2px_0px_0px_#0F172A] tracking-wider whitespace-nowrap">Proses</span>
                                        @elseif($aktivitas->status == 'Disetujui_Pimpinan')
                                            <span class="bg-[#059669] border-2 border-[#0F172A] rounded-md px-4 py-1.5 text-xs uppercase text-white font-black shadow-[2px_2px_0px_0px_#0F172A] tracking-wider whitespace-nowrap">Disetujui</span>
                                        @else
                                            <span class="bg-[#DC2626] border-2 border-[#0F172A] rounded-md px-4 py-1.5 text-xs uppercase text-white font-black shadow-[2px_2px_0px_0px_#0F172A] tracking-wider whitespace-nowrap">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center font-bold text-gray-500 text-base md:text-lg uppercase">
                                        Belum ada jejak aktivitas di sistem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Chart Statistik -->
            <div class="bg-white border-2 border-[#0F172A] rounded-xl shadow-[4px_4px_0px_0px_#0F172A] flex flex-col h-full overflow-hidden">
                <div class="bg-[#F8F9FA] border-b-2 border-[#0F172A] p-4 text-center">
                    <h4 class="font-black text-lg uppercase tracking-tight text-[#8B0000]">Distribusi Dokumen</h4>
                </div>
                <div class="p-6 flex-1 flex items-center justify-center min-h-[300px]">
                    <canvas id="statistikChart"></canvas>
                </div>
            </div>

        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const ctx = document.getElementById('statistikChart').getContext('2d');

            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.font.weight = 'bold';
            Chart.defaults.color = '#0F172A';

            new Chart(ctx, {
                type: 'doughnut', 
                data: {
                    labels: ['Surat Tugas', 'Pangkat', 'Jabfung'],
                    datasets: [{
                        label: 'Total',
                        data: [{{ $totalSuratTugas }}, {{ $totalPangkat }}, {{ $totalJabfung }}],
                        backgroundColor: [
                            '#059669', 
                            '#8B0000', 
                            '#D97706' 
                        ],
                        borderColor: '#0F172A',
                        borderWidth: 3,
                        hoverOffset: 8,
                        hoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: 10
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 14, weight: 'bold' },
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'rect'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 16, weight: 'bold' },
                            padding: 12,
                            borderColor: '#ffffff',
                            borderWidth: 2,
                            displayColors: false
                        }
                    }
                }
            });
        });
    </script>
@endsection