@extends('layouts.app')

@section('header_title', 'Pengelolaan Linen')
@section('header_subtitle', 'Inventory & Control System Linen Rumah Sakit')

@section('content')
<div class="space-y-8 animate-fade-in">
    <!-- Top Action and Search -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <a href="{{ route('pegawai.linens.create') }}" class="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all">
            <i class="fas fa-plus"></i>
            <span>Tambah Linen</span>
        </a>

        <form action="{{ route('pegawai.linens') }}" method="GET" class="w-full sm:w-80">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}"
                       placeholder="Cari ID / Nama linen..." 
                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm">
            </div>
        </form>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Linen -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Total Linen</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $totalLinen }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-tshirt"></i>
            </div>
        </div>

        <!-- Bersih -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Bersih</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $bersihCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Diproses -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Diproses</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $diprosesCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-sync-alt"></i>
            </div>
        </div>

        <!-- Rusak -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Rusak</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $rusakCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Daftar Linen</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">Nama Linen</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6">Stok</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($linens as $linen)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-teal-600">{{ $linen->code }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $linen->nama_linen }}</td>
                            <td class="py-4 px-6 text-slate-500">{{ $linen->kategori }}</td>
                            <td class="py-4 px-6 font-bold text-slate-800">{{ $linen->stok }}</td>
                            <td class="py-4 px-6">
                                <!-- Quick Status Update Dropdown Form -->
                                <form action="{{ route('pegawai.linens.status', $linen) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" 
                                            onchange="this.form.submit()"
                                            class="px-3 py-1.5 rounded-full text-xs font-semibold border-0 cursor-pointer focus:ring-2 focus:ring-offset-1 focus:ring-teal-500
                                            {{ $linen->status === 'Bersih' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                            {{ $linen->status === 'Kotor' ? 'bg-amber-50 text-amber-600' : '' }}
                                            {{ $linen->status === 'Diproses' ? 'bg-blue-50 text-blue-600' : '' }}
                                            {{ $linen->status === 'Rusak' ? 'bg-rose-50 text-rose-600' : '' }}
                                            ">
                                        <option value="Bersih" {{ $linen->status === 'Bersih' ? 'selected' : '' }}>Bersih</option>
                                        <option value="Kotor" {{ $linen->status === 'Kotor' ? 'selected' : '' }}>Kotor</option>
                                        <option value="Diproses" {{ $linen->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Rusak" {{ $linen->status === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                    </select>
                                </form>
                            </td>
                            <td class="py-4 px-6 flex items-center justify-center gap-2">
                                <!-- Edit Button -->
                                <a href="{{ route('pegawai.linens.edit', $linen) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-colors">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                
                                <!-- Delete Form -->
                                <form action="{{ route('pegawai.linens.destroy', $linen) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus linen ini?')">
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
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Tidak ada data linen ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
