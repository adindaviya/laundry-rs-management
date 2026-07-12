@extends('layouts.app')

@section('header_title', 'Distribusi Linen')
@section('header_subtitle', 'Pengelolaan distribusi linen ke setiap unit rumah sakit')

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Top Action and Search -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <a href="{{ route('pegawai.distribusi.create') }}" class="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all">
            <i class="fas fa-plus"></i>
            <span>Distribusi Baru</span>
        </a>

        <form action="{{ route('pegawai.distribusi') }}" method="GET" class="w-full sm:w-80">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}"
                       placeholder="Cari distribusi..." 
                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm">
            </div>
        </form>
    </div>

    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Distribusi -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Total Distribusi</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $totalDistribusi }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-boxes"></i>
            </div>
        </div>

        <!-- Dikirim -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Dikirim</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $dikirimCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-truck"></i>
            </div>
        </div>

        <!-- Diterima -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Diterima</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $diterimaCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Menunggu</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $menungguCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Daftar Distribusi Linen</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">Kode</th>
                        <th class="py-4 px-6">Ruangan</th>
                        <th class="py-4 px-6">Jenis Linen</th>
                        <th class="py-4 px-6">Jumlah</th>
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($distribusis as $dist)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-teal-600">{{ $dist->kode }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $dist->ruangan }}</td>
                            <td class="py-4 px-6 text-slate-500">{{ $dist->item ? $dist->item->nama_item : '-' }}</td>
                            <td class="py-4 px-6 font-bold text-slate-800">{{ $dist->jumlah }}</td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $dist->tanggal ? $dist->tanggal->format('Y-m-d') : '-' }}
                            </td>
                            <td class="py-4 px-6">
                                @if($dist->status === 'Dikirim')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Dikirim</span>
                                @elseif($dist->status === 'Diterima')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">Diterima</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">Menunggu</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 flex items-center justify-center gap-2">
                                <!-- Edit Button -->
                                <a href="{{ route('pegawai.distribusi.edit', $dist) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                
                                <!-- Delete Form -->
                                <form action="{{ route('pegawai.distribusi.destroy', $dist) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data distribusi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <i class="fas fa-truck-loading text-3xl mb-3 block"></i>
                                Tidak ada data distribusi linen
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
