@extends('layouts.app')

@section('header_title', 'Edit Distribusi Linen')
@section('header_subtitle', 'Perbarui informasi distribusi linen')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in">

    <!-- Back Button -->
    <div>
        <a href="{{ route('pegawai.distribusi') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800 font-semibold transition-colors">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Distribusi Linen</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Form Edit Distribusi</h3>
            <p class="text-xs text-slate-500 mt-1">Perbarui data distribusi: <span class="font-semibold text-teal-600">{{ $distribusi->kode }}</span></p>
        </div>

        <form action="{{ route('pegawai.distribusi.update', $distribusi) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Kode Distribusi -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Kode Distribusi <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="kode"
                       value="{{ old('kode', $distribusi->kode) }}"
                       placeholder="Contoh: DST-004"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('kode') border-rose-500 @enderror"
                       required>
                @error('kode')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ruangan / Unit RS -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Ruangan / Unit RS <span class="text-rose-500">*</span></label>
                <select name="ruangan"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('ruangan') border-rose-500 @enderror"
                        required>
                    <option value="">Pilih Ruangan</option>
                    <option value="ICU" {{ old('ruangan', $distribusi->ruangan) === 'ICU' ? 'selected' : '' }}>ICU</option>
                    <option value="IGD" {{ old('ruangan', $distribusi->ruangan) === 'IGD' ? 'selected' : '' }}>IGD</option>
                    <option value="Rawat Inap" {{ old('ruangan', $distribusi->ruangan) === 'Rawat Inap' ? 'selected' : '' }}>Rawat Inap</option>
                    <option value="Kamar Operasi" {{ old('ruangan', $distribusi->ruangan) === 'Kamar Operasi' ? 'selected' : '' }}>Kamar Operasi</option>
                </select>
                @error('ruangan')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Linen yang Didistribusikan (Read-only untuk edit) -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Linen yang Didistribusikan</label>
                <input type="text"
                       value="{{ $distribusi->item ? $distribusi->item->nama_item : 'N/A' }}"
                       class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl text-sm text-slate-600"
                       disabled>
                <p class="mt-1.5 text-xs text-slate-400">Item linen tidak dapat diubah saat edit</p>
            </div>

            <!-- Jumlah & Tanggal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Jumlah <span class="text-rose-500">*</span></label>
                    <input type="number"
                           name="jumlah"
                           value="{{ old('jumlah', $distribusi->jumlah) }}"
                           min="1"
                           placeholder="1"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('jumlah') border-rose-500 @enderror"
                           required>
                    @error('jumlah')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Tanggal <span class="text-rose-500">*</span></label>
                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal', $distribusi->tanggal ? $distribusi->tanggal->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('tanggal') border-rose-500 @enderror"
                           required>
                    @error('tanggal')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Status <span class="text-rose-500">*</span></label>
                <select name="status"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('status') border-rose-500 @enderror"
                        required>
                    <option value="">Pilih Status</option>
                    <option value="Menunggu" {{ old('status', $distribusi->status) === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dikirim" {{ old('status', $distribusi->status) === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="Diterima" {{ old('status', $distribusi->status) === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                </select>
                @error('status')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('pegawai.distribusi') }}"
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
