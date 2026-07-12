@extends('layouts.app')

@section('header_title', 'Edit Mesin Laundry')
@section('header_subtitle', 'Perbarui data mesin laundry')

@section('content')
<div class="max-w-2xl animate-fade-in">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Form Edit Mesin</h3>
                <p class="text-xs text-slate-400 mt-1">Perbarui data mesin laundry</p>
            </div>
            <a href="{{ route('admin.mesin') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.mesin.update', $mesin) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Kode Mesin</label>
                <input type="text"
                       name="code"
                       value="{{ old('code', $mesin->code) }}"
                       placeholder="Contoh: MSN-005"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('code') border-rose-300 @enderror"
                       required>
                @error('code')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Nama Mesin</label>
                <input type="text"
                       name="nama_mesin"
                       value="{{ old('nama_mesin', $mesin->nama_mesin) }}"
                       placeholder="Contoh: Washer 03"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('nama_mesin') border-rose-300 @enderror"
                       required>
                @error('nama_mesin')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Jenis Mesin</label>
                <select name="jenis"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('jenis') border-rose-300 @enderror"
                        required>
                    <option value="">Pilih Jenis Mesin</option>
                    <option value="Mesin Cuci" {{ old('jenis', $mesin->jenis) == 'Mesin Cuci' ? 'selected' : '' }}>Mesin Cuci</option>
                    <option value="Mesin Pengering" {{ old('jenis', $mesin->jenis) == 'Mesin Pengering' ? 'selected' : '' }}>Mesin Pengering</option>
                    <option value="Mesin Setrika" {{ old('jenis', $mesin->jenis) == 'Mesin Setrika' ? 'selected' : '' }}>Mesin Setrika</option>
                </select>
                @error('jenis')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Kapasitas (Kg)</label>
                    <input type="number"
                           name="kapasitas"
                           value="{{ old('kapasitas', $mesin->kapasitas) }}"
                           min="1"
                           placeholder="50"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('kapasitas') border-rose-300 @enderror"
                           required>
                    @error('kapasitas')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           value="{{ old('lokasi', $mesin->lokasi) }}"
                           placeholder="Area Pencucian"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('lokasi') border-rose-300 @enderror"
                           required>
                    @error('lokasi')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Status</label>
                <select name="status"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('status') border-rose-300 @enderror"
                        required>
                    <option value="">Pilih Status</option>
                    <option value="Aktif" {{ old('status', $mesin->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Maintenance" {{ old('status', $mesin->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="Rusak" {{ old('status', $mesin->status) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                @error('status')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.mesin') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-sm transition-all">
                    <i class="fas fa-save mr-2"></i>
                    Update Mesin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
