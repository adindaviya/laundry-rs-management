@extends('layouts.app')

@section('header_title', 'Kelola Stok Laundry')
@section('header_subtitle', 'Monitoring persediaan linen dan bahan laundry')

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Top Action Row -->
    <div class="flex justify-end">
        <a href="{{ route('pegawai.stok.create') }}" class="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all">
            <i class="fas fa-plus"></i>
            <span>Tambah Stok</span>
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Item -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Total Item</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $totalItem }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-cubes"></i>
            </div>
        </div>

        <!-- Stok Aman -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Stok Aman</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $stokAman }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Stok Menipis</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $stokMenipis }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>

        <!-- Stok Habis -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Stok Habis</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $stokHabis }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Data Persediaan Laundry</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">Nama Item</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6">Stok Saat Ini</th>
                        <th class="py-4 px-6">Minimum Stok</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Kapasitas</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $item->nama_item }}</td>
                            <td class="py-4 px-6 text-slate-500">{{ $item->kategori }}</td>
                            <td class="py-4 px-6 font-bold text-slate-800">
                                {{ $item->stok_saat_ini }} {{ $item->satuan }}
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $item->minimum_stok }} {{ $item->satuan }}
                            </td>
                            <td class="py-4 px-6">
                                @if($item->status === 'Aman')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">Aman</span>
                                @elseif($item->status === 'Menipis')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">Menipis</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600">Habis</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 w-48">
                                <div class="space-y-1">
                                    <span class="text-xs font-bold text-slate-500 block">{{ $item->capacity_percentage }}%</span>
                                    <div class="w-full bg-slate-100 rounded-full h-2">
                                        <div class="h-2 rounded-full transition-all duration-300
                                            {{ $item->status === 'Aman' ? 'bg-teal-500' : '' }}
                                            {{ $item->status === 'Menipis' ? 'bg-amber-500' : '' }}
                                            {{ $item->status === 'Habis' ? 'bg-rose-500' : '' }}
                                            " style="width: {{ $item->capacity_percentage }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <!-- Increment stock -->
                                    <form action="{{ route('pegawai.stok.increment', $item) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center hover:bg-teal-100 transition-colors">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </form>

                                    <!-- Decrement stock -->
                                    <form action="{{ route('pegawai.stok.decrement', $item) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <i class="fas fa-boxes text-3xl mb-3 block"></i>
                                Tidak ada data persediaan stok
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
