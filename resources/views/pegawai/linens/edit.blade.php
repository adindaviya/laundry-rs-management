@extends('layouts.app')

@section('header_title', 'Edit Data Linen')
@section('header_subtitle', 'Perbarui informasi linen dalam sistem inventory')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in">

    <!-- Back Button -->
    <div>
        <a href="{{ route('pegawai.linens') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800 font-semibold transition-colors">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Pengelolaan Linen</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Form Edit Linen</h3>
            <p class="text-xs text-slate-500 mt-1">Perbarui data linen: <span class="font-semibold text-teal-600">{{ $linen->code }}</span></p>
        </div>

        <form action="{{ route('pegawai.linens.update', $linen) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Kode Linen -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Kode Linen <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="code"
                       value="{{ old('code', $linen->code) }}"
                       placeholder="Contoh: LN-005"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('code') border-rose-500 @enderror"
                       required>
                @error('code')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Linen -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Nama Linen <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="nama_linen"
                       value="{{ old('nama_linen', $linen->nama_linen) }}"
                       placeholder="Contoh: Sprei Anak"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('nama_linen') border-rose-500 @enderror"
                       required>
                @error('nama_linen')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Kategori <span class="text-rose-500">*</span></label>
                <select name="kategori"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('kategori') border-rose-500 @enderror"
                        required>
                    <option value="">Pilih Kategori</option>
                    <option value="Sprei" {{ old('kategori', $linen->kategori) === 'Sprei' ? 'selected' : '' }}>Sprei</option>
                    <option value="Selimut" {{ old('kategori', $linen->kategori) === 'Selimut' ? 'selected' : '' }}>Selimut</option>
                    <option value="Pakaian" {{ old('kategori', $linen->kategori) === 'Pakaian' ? 'selected' : '' }}>Pakaian</option>
                    <option value="Handuk" {{ old('kategori', $linen->kategori) === 'Handuk' ? 'selected' : '' }}>Handuk</option>
                </select>
                @error('kategori')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah Stok -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Jumlah Stok <span class="text-rose-500">*</span></label>
                <input type="number"
                       name="stok"
                       value="{{ old('stok', $linen->stok) }}"
                       min="0"
                       placeholder="0"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('stok') border-rose-500 @enderror"
                       required>
                @error('stok')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Status <span class="text-rose-500">*</span></label>
                <select name="status"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('status') border-rose-500 @enderror"
                        required>
                    <option value="">Pilih Status</option>
                    <option value="Bersih" {{ old('status', $linen->status) === 'Bersih' ? 'selected' : '' }}>Bersih</option>
                    <option value="Kotor" {{ old('status', $linen->status) === 'Kotor' ? 'selected' : '' }}>Kotor</option>
                    <option value="Diproses" {{ old('status', $linen->status) === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Rusak" {{ old('status', $linen->status) === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                @error('status')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('pegawai.linens') }}"
                   class="w-full sm:w-auto px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold text-center transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold transition-all shadow-sm">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
