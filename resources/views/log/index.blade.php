@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')
@section('header', 'Audit Trail Sistem')

@section('content')
    <div class="animate__animated animate__fadeInUp max-w-7xl mx-auto space-y-6">

        <!-- Header Banner -->
        <div
            class="bg-white border-4 border-black rounded-xl p-6 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] flex flex-col md:flex-row justify-between items-center gap-4 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-[#FF6B6B] rounded-full border-4 border-black opacity-20">
            </div>
            <div class="relative z-10">
                <h2 class="text-3xl font-black uppercase tracking-tighter">Riwayat Aktivitas </h2>
                <p class="text-gray-600 font-bold mt-1">Pemantauan log audit seluruh aksi pengguna di sistem.</p>
            </div>
            <div class="relative z-10">
                <span
                    class="bg-[#FFE66D] text-black font-black uppercase px-4 py-2 rounded-lg border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                    Total Log: {{ $logs->count() }}
                </span>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white border-4 border-black rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
            <div class="bg-black p-4 text-white flex justify-between items-center">
                <h3 class="font-black uppercase tracking-widest flex items-center gap-2">
                    Daftar Aktivitas Sistem
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-[#FFE66D] border-b-4 border-black text-black text-sm uppercase font-black tracking-wider">
                            <th class="p-4 border-r-4 border-black w-24">ID Log</th>
                            <th class="p-4 border-r-4 border-black w-48">Waktu</th>
                            <th class="p-4 border-r-4 border-black w-48">Akun</th>
                            <th class="p-4 border-r-4 border-black w-32">Tindakan</th>
                            <th class="p-4">Deskripsi Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-[#FFFDEB] transition-colors">
                                <td class="p-4 border-r-4 border-black font-black text-gray-500">
                                    #{{ str_pad($log->id_log, 4, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="p-4 border-r-4 border-black font-bold">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="p-4 border-r-4 border-black font-bold">
                                    @if ($log->pengguna)
                                        <span
                                            class="bg-[#4ECDC4] text-black px-2 py-1 rounded border-2 border-black whitespace-nowrap">
                                            {{ $log->pengguna->nama_pengguna }}
                                        </span>
                                    @else
                                        <span
                                            class="bg-gray-200 text-gray-500 px-2 py-1 rounded border-2 border-gray-400">SISTEM</span>
                                    @endif
                                </td>
                                <td class="p-4 border-r-4 border-black font-black">
                                    @php
                                        $warnaTindakan = 'bg-gray-200';
                                        if (in_array($log->tindakan, ['CREATE', 'APPROVE'])) {
                                            $warnaTindakan = 'bg-green-400';
                                        }
                                        if (in_array($log->tindakan, ['UPDATE', 'VERIFY'])) {
                                            $warnaTindakan = 'bg-[#FFE66D]';
                                        }
                                        if ($log->tindakan == 'DELETE') {
                                            $warnaTindakan = 'bg-[#FF6B6B] text-white';
                                        }
                                    @endphp
                                    <span
                                        class="{{ $warnaTindakan }} px-2 py-1 rounded border-2 border-black border-dashed">
                                        {{ $log->tindakan }}
                                    </span>
                                </td>
                                <td class="p-4 font-medium text-gray-800">
                                    {{ $log->deskripsi }}
                                    @if ($log->ip_address)
                                        <br><span class="text-xs text-gray-400 font-mono">IP: {{ $log->ip_address }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="p-8 text-center text-gray-500 font-bold uppercase tracking-widest border-t-4 border-black">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
