@extends('layouts.app')

@section('header_title', 'Tambah Item Stok Baru')
@section('header_subtitle', 'Tambahkan item persediaan linen dan bahan laundry')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in">

    <!-- Back Button -->
    <div>
        <a href="{{ route('pegawai.stok') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800 font-semibold transition-colors">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Kelola Stok</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Form Tambah Item Stok</h3>
            <p class="text-xs text-slate-500 mt-1">Isi data item persediaan yang akan ditambahkan</p>
        </div>

        <form action="{{ route('pegawai.stok.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Nama Item -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Nama Item <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="nama_item"
                       value="{{ old('nama_item') }}"
                       placeholder="Contoh: Deterjen Wangi"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('nama_item') border-rose-500 @enderror"
                       required>
                @error('nama_item')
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
                    <option value="Linen" {{ old('kategori') === 'Linen' ? 'selected' : '' }}>Linen</option>
                    <option value="Bahan Laundry" {{ old('kategori') === 'Bahan Laundry' ? 'selected' : '' }}>Bahan Laundry</option>
                    <option value="Perlengkapan" {{ old('kategori') === 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                </select>
                @error('kategori')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Stok Awal & Satuan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Stok Awal <span class="text-rose-500">*</span></label>
                    <input type="number"
                           name="stok_saat_ini"
                           value="{{ old('stok_saat_ini') }}"
                           min="0"
                           placeholder="0"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('stok_saat_ini') border-rose-500 @enderror"
                           required>
                    @error('stok_saat_ini')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Satuan <span class="text-rose-500">*</span></label>
                    <select name="satuan"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('satuan') border-rose-500 @enderror"
                            required>
                        <option value="">Pilih Satuan</option>
                        <option value="Pcs" {{ old('satuan') === 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="Kg" {{ old('satuan') === 'Kg' ? 'selected' : '' }}>Kg</option>
                        <option value="Liter" {{ old('satuan') === 'Liter' ? 'selected' : '' }}>Liter</option>
                    </select>
                    @error('satuan')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Minimum & Maksimum Stok -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Minimum Stok <span class="text-rose-500">*</span></label>
                    <input type="number"
                           name="minimum_stok"
                           value="{{ old('minimum_stok') }}"
                           min="0"
                           placeholder="0"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('minimum_stok') border-rose-500 @enderror"
                           required>
                    @error('minimum_stok')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Maksimum Stok <span class="text-rose-500">*</span></label>
                    <input type="number"
                           name="maksimum_stok"
                           value="{{ old('maksimum_stok') }}"
                           min="1"
                           placeholder="100"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all @error('maksimum_stok') border-rose-500 @enderror"
                           required>
                    @error('maksimum_stok')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('pegawai.stok') }}"
                   class="w-full sm:w-auto px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold text-center transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold transition-all shadow-sm">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Item Stok
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
