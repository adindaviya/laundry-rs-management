@extends('layouts.app')

@section('header_title', 'Distribusi Linen Baru')
@section('header_subtitle', 'Buat distribusi linen ke unit rumah sakit')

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
            <h3 class="text-base font-bold text-slate-800">Form Distribusi Linen Baru</h3>
            <p class="text-xs text-slate-500 mt-1">Isi data distribusi linen ke unit/ruangan rumah sakit</p>
        </div>

        <form action="{{ route('pegawai.distribusi.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Kode Distribusi -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Kode Distribusi <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="kode"
                       value="{{ old('kode') }}"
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
                    <option value="ICU" {{ old('ruangan') === 'ICU' ? 'selected' : '' }}>ICU</option>
                    <option value="IGD" {{ old('ruangan') === 'IGD' ? 'selected' : '' }}>IGD</option>
                    <option value="Rawat Inap" {{ old('ruangan') === 'Rawat Inap' ? 'selected' : '' }}>Rawat Inap</option>
                    <option value="Kamar Operasi" {{ old('ruangan') === 'Kamar Operasi' ? 'selected' : '' }}>Kamar Operasi</option>
                </select>
                @error('ruangan')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Linen yang Didistribusikan -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Linen yang Didistribusikan <span class="text-rose-500">*</span></label>
                <select name="stok_item_id"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('stok_item_id') border-rose-500 @enderror"
                        required>
                    <option value="">Pilih Linen</option>
                    @foreach($stokItems as $item)
                        <option value="{{ $item->id }}" {{ old('stok_item_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_item }} (Stok: {{ $item->stok_saat_ini }} {{ $item->satuan }})
                        </option>
                    @endforeach
                </select>
                @error('stok_item_id')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah & Tanggal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Jumlah <span class="text-rose-500">*</span></label>
                    <input type="number"
                           name="jumlah"
                           value="{{ old('jumlah') }}"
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
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('tanggal') border-rose-500 @enderror"
                           required>
                    @error('tanggal')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status Awal -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Status Awal <span class="text-rose-500">*</span></label>
                <select name="status"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('status') border-rose-500 @enderror"
                        required>
                    <option value="">Pilih Status</option>
                    <option value="Menunggu" {{ old('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dikirim" {{ old('status') === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="Diterima" {{ old('status') === 'Diterima' ? 'selected' : '' }}>Diterima</option>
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
                    <i class="fas fa-paper-plane mr-2"></i>
                    Kirim Distribusi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
