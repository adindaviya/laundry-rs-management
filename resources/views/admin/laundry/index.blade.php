@extends('layouts.app')

@section('header_title', 'Monitoring Laundry')
@section('header_subtitle', 'Monitoring status proses laundry linen rumah sakit')

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Top Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Menunggu -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Menunggu</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $menungguCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="far fa-clock"></i>
            </div>
        </div>

        <!-- Diproses -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Diproses</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $diprosesCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-soap"></i>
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

        <!-- Mesin Aktif -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Mesin Aktif</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $mesinAktifCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-cogs"></i>
            </div>
        </div>
    </div>

    <!-- Section: Monitoring Mesin Laundry -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
            <i class="fas fa-desktop text-teal-600"></i> Monitoring Mesin Laundry
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($mesins as $mesin)
                <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">{{ $mesin->nama_mesin }}</h4>
                            <span class="text-[10px] text-slate-400 font-medium">Kapasitas: {{ $mesin->kapasitas }} Kg</span>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-600">
                            {{ $mesin->status }}
                        </span>
                    </div>

                    @php
                        $mockPercent = $mesin->code === 'MSN-001' ? 75 : ($mesin->code === 'MSN-002' ? 66 : 50);
                        $mockKg = (int)($mesin->kapasitas * ($mockPercent / 100));
                    @endphp

                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>Kapasitas : {{ $mockKg }}/{{ $mesin->kapasitas }}Kg</span>
                            <span>{{ $mockPercent }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="bg-teal-500 h-2 rounded-full" style="width: {{ $mockPercent }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Section: Daftar Batch Laundry -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Daftar Batch Laundry</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">Kode Batch</th>
                        <th class="py-4 px-6">Asal Ruangan</th>
                        <th class="py-4 px-6">Jumlah Linen</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Progress</th>
                        <th class="py-4 px-6">Durasi</th>
                        <th class="py-4 px-6">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-teal-600">{{ $batch->kode_batch }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $batch->asal_ruangan }}</td>
                            <td class="py-4 px-6 text-slate-500">{{ $batch->jumlah_linen }} Item</td>
                            <td class="py-4 px-6">
                                @if($batch->status === 'Menunggu')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Menunggu</span>
                                @elseif($batch->status === 'Pencucian')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">Pencucian</span>
                                @elseif($batch->status === 'Pengeringan')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-600">Pengeringan</span>
                                @elseif($batch->status === 'Penyetrikaan')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Penyetrikaan</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">Selesai</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 w-48">
                                <div class="space-y-1.5">
                                    <span class="text-xs font-bold text-slate-600 block">{{ $batch->progress }}%</span>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                                        <div class="bg-teal-500 h-1.5 rounded-full transition-all duration-300" style="width: {{ $batch->progress }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                @if($batch->duration_minutes)
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="far fa-clock text-slate-400"></i>
                                        {{ $batch->duration_minutes }} menit
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                                        <i class="far fa-clock"></i> -
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($batch->status === 'Selesai')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">
                                        <i class="fas fa-check text-[10px]"></i> Selesai
                                    </span>
                                @elseif($batch->status === 'Menunggu')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                        Menunggu Proses
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">
                                        Sedang Diproses
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <i class="fas fa-spinner text-3xl mb-3 block"></i>
                                Tidak ada data batch laundry
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
