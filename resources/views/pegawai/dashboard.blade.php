@extends('layouts.app')

@section('header_title', 'Dashboard Pegawai Laundry')
@section('header_subtitle', 'Monitoring Aktivitas Harian')

@section('content')
<div class="space-y-8 animate-fade-in" data-aos="fade-up">
    <!-- Greeting Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-teal-600 to-teal-800 text-white p-8 shadow-md">
        <!-- Abstract shape design in background -->
        <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none translate-x-12 translate-y-12">
            <i class="fas fa-shopping-basket text-[200px]"></i>
        </div>
        <div class="relative z-10 space-y-2">
            <h3 class="text-2xl font-bold flex items-center gap-2">
                Selamat Datang 👋
            </h3>
            <h4 class="text-lg font-medium text-teal-100">{{ auth()->user()->name }}</h4>
            <p class="text-xs text-teal-50/80 font-light">Pegawai Laundry Rumah Sakit</p>
        </div>
    </div>

    <!-- Quick Stats Cards (4 Columns) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Linen Masuk -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Linen Masuk</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $linenMasukCount }}</span>
                <span class="text-[10px] font-medium text-slate-400 block mt-0.5">Hari Ini</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-tshirt"></i>
            </div>
        </div>

        <!-- Diproses -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Diproses</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $diprosesCount }}</span>
                <span class="text-[10px] font-medium text-slate-400 block mt-0.5">Hari Ini</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fas fa-soap"></i>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Selesai</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $selesaiCount }}</span>
                <span class="text-[10px] font-medium text-slate-400 block mt-0.5">Hari Ini</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Distribusi -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Distribusi</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $distribusiCount }}</span>
                <span class="text-[10px] font-medium text-slate-400 block mt-0.5">Hari Ini</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-truck"></i>
            </div>
        </div>
    </div>

    <!-- Target Kerja Hari Ini -->
    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-slate-800">Target Kerja Hari Ini</span>
            <span class="text-sm font-extrabold text-teal-600">{{ $targetProgress }}%</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3">
            <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-3 rounded-full" style="width: {{ $targetProgress }}%"></div>
        </div>
    </div>

    <!-- Row with Two Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Tugas Saya Hari Ini -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm lg:col-span-8 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <i class="fas fa-tasks text-teal-600"></i> Tugas Saya Hari Ini
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 font-semibold">
                                <th class="pb-3 pr-4">Jenis Linen</th>
                                <th class="pb-3 px-4">Qty</th>
                                <th class="pb-3 pl-4">Proses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($myTasks as $task)
                                <tr>
                                    <td class="py-4 pr-4 font-semibold text-slate-700">{{ $task['jenis_linen'] }}</td>
                                    <td class="py-4 px-4 font-bold text-slate-800">{{ $task['qty'] }}</td>
                                    <td class="py-4 pl-4">
                                        @if($task['proses'] === 'Pencucian')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Pencucian</span>
                                        @elseif($task['proses'] === 'Pengeringan')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">Pengeringan</span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-600">Pelipatan</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-slate-50 flex justify-center">
                <a href="{{ route('pegawai.laundry') }}" class="text-xs text-teal-600 hover:text-teal-700 font-semibold inline-flex items-center gap-2 transition-colors">
                    Lihat Semua Tugas <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm lg:col-span-4 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <i class="fas fa-history text-teal-600"></i> Aktivitas Terbaru
                </h3>
                <div class="space-y-6">
                    @foreach($recentActivities as $act)
                        <div class="flex items-start gap-4">
                            <div class="w-2.5 h-2.5 rounded-full mt-1.5 {{ $act['status'] === 'Selesai' ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></div>
                            <div class="flex-1 space-y-1">
                                <p class="text-sm font-semibold text-slate-700 leading-tight">{{ $act['text'] }}</p>
                                <span class="text-[10px] text-slate-400 font-medium block">{{ $act['time'] }}</span>
                            </div>
                            <div>
                                @if($act['status'] === 'Selesai')
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-600">Selesai</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-600">Proses</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-50 flex justify-center">
                <a href="{{ route('pegawai.linens') }}" class="text-xs text-teal-600 hover:text-teal-700 font-semibold inline-flex items-center gap-2 transition-colors">
                    Lihat Semua Aktivitas <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
