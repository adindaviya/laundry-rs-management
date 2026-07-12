@extends('layouts.app')

@section('header_title', 'Laporan Laundry Rumah Sakit')
@section('header_subtitle', 'Rekapitulasi aktivitas laundry dan distribusi linen')

@section('content')
<div class="space-y-8 animate-fade-in">
    <!-- Top Export Actions -->
    <div class="flex justify-end gap-3">
        <!-- PDF Export -->
        <a href="{{ route('admin.laporan.pdf') }}" class="flex items-center gap-2 px-5 py-3 bg-rose-600 hover:bg-rose-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all">
            <i class="fas fa-file-pdf"></i>
            <span>Export PDF</span>
        </a>
        <!-- Excel Export -->
        <a href="{{ route('admin.laporan.excel') }}" class="flex items-center gap-2 px-5 py-3 bg-teal-800 hover:bg-teal-900 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all">
            <i class="fas fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Batch -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Total Batch</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $totalBatch }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-clipboard-list"></i>
            </div>
        </div>

        <!-- Total Linen -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Total Linen</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $totalLinen }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-hospital"></i>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Selesai</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $selesaiCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Pending</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $pendingCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="far fa-clock"></i>
            </div>
        </div>
    </div>

    <!-- Tingkat Penyelesaian Laundry Progress Bar -->
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-slate-800">Tingkat Penyelesaian Laundry</span>
            <span class="text-sm font-extrabold text-teal-600">94% Batch Selesai</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3">
            <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-3 rounded-full" style="width: 94%"></div>
        </div>
    </div>

    <!-- Rekapitulasi Per Ruangan -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Rekapitulasi Per Ruangan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">Ruangan</th>
                        <th class="py-4 px-6">Total Batch</th>
                        <th class="py-4 px-6">Total Linen</th>
                        <th class="py-4 px-6">Selesai</th>
                        <th class="py-4 px-6">Pending</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($roomSummary as $room)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $room['nama'] }}</td>
                            <td class="py-4 px-6 font-bold text-slate-800">{{ $room['batch'] }}</td>
                            <td class="py-4 px-6 text-slate-500">{{ $room['linen'] }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-50 text-emerald-600 font-bold text-xs">
                                    {{ $room['selesai'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-50 text-amber-600 font-bold text-xs">
                                    {{ $room['pending'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Riwayat Aktivitas Laundry -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Riwayat Aktivitas Laundry</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">Kode Batch</th>
                        <th class="py-4 px-6">Ruangan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($history as $batch)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-teal-600">{{ $batch->kode_batch }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $batch->asal_ruangan }}</td>
                            <td class="py-4 px-6">
                                @if($batch->status === 'Selesai')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">Selesai</span>
                                @elseif($batch->status === 'Menunggu')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Menunggu</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">Proses</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-500 font-medium">
                                {{ $batch->updated_at ? $batch->updated_at->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400">
                                <i class="fas fa-history text-3xl mb-3 block"></i>
                                Tidak ada data riwayat laundry
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
