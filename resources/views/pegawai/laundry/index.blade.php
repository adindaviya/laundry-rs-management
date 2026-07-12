@extends('layouts.app')

@section('header_title', 'Laundry Process Center')
@section('header_subtitle', 'Monitoring & Control System Laundry Rumah Sakit')

@section('content')
<div class="space-y-8 animate-fade-in" x-data="{ startModalOpen: false, selectedBatch: { id: '', code: '' } }">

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

                    <!-- Simulate load progress/usage for active machines dynamically -->
                    @php
                        // Allocate temporary static or dynamic load percentage for mock appearance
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
                        <th class="py-4 px-6 text-center">Aksi</th>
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
                            <td class="py-4 px-6 text-center">
                                @if($batch->status === 'Menunggu')
                                    <!-- Play/Start Button trigger Modal -->
                                    <button @click="
                                        selectedBatch = { id: '{{ $batch->id }}', code: '{{ $batch->kode_batch }}' };
                                        startModalOpen = true;
                                    " class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                        <i class="fas fa-play text-[10px]"></i>
                                        <span>Mulai</span>
                                    </button>
                                @elseif($batch->status === 'Selesai')
                                    <!-- Finished Disabled State -->
                                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 text-emerald-600 text-xs font-bold rounded-xl border border-emerald-100">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <!-- Next Transition Form -->
                                    <form action="{{ route('pegawai.laundry.next', $batch) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                            <i class="fas fa-sync-alt text-[10px]"></i>
                                            <span>Next</span>
                                        </button>
                                    </form>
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

    <!-- START BATCH MODAL (SELECT MACHINE) -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/50 backdrop-blur-sm"
         x-show="startModalOpen"
         x-transition
         x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden border border-slate-100" @click.away="startModalOpen = false">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Mulai Proses Batch</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Alokasikan mesin untuk Batch <span class="font-semibold text-teal-600" x-text="selectedBatch.code"></span></p>
                </div>
                <button @click="startModalOpen = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form :action="'{{ url('pegawai/laundry') }}/' + selectedBatch.id + '/start'" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Pilih Mesin Laundry</label>
                    <select name="mesin_id" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-1 focus:ring-teal-500 focus:outline-none" required>
                        @foreach($mesins as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mesin }} ({{ $m->jenis }} - Kapasitas: {{ $m->kapasitas }} Kg)</option>
                        @endforeach
                    </select>
                </div>
                <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100 mt-6">
                    <button type="button" @click="startModalOpen = false" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-semibold">Mulai Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
