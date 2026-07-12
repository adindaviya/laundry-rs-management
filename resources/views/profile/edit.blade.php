@extends('layouts.app')

@section('header_title', 'Edit Profil Saya')
@section('header_subtitle', 'Perbarui informasi akun Anda')

@section('content')
<div class="max-w-2xl animate-fade-in">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-teal-600 text-white flex items-center justify-center text-2xl font-bold shadow-lg">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Profil Saya</h3>
                    <p class="text-xs text-slate-400 mt-1">Kelola informasi akun pribadi Anda</p>
                </div>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <!-- Current Role Info (Read-only) -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Role Akun</p>
                        <p class="text-sm font-bold text-slate-800 mt-1 capitalize">{{ $user->role }}</p>
                    </div>
                    <div class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $user->role === 'admin' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $user->role === 'admin' ? 'Administrator' : 'Pegawai' }}
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       placeholder="Masukkan nama lengkap"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('name') border-rose-300 @enderror"
                       required>
                @error('name')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Username</label>
                <input type="text"
                       name="username"
                       value="{{ old('username', $user->username) }}"
                       placeholder="Masukkan username"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('username') border-rose-300 @enderror"
                       required>
                @error('username')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-100">
                <h4 class="text-sm font-semibold text-slate-700 mb-3">Ubah Password (Opsional)</h4>
                <p class="text-xs text-slate-500 mb-4">
                    <i class="fas fa-info-circle text-teal-500"></i>
                    Kosongkan jika tidak ingin mengubah password
                </p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Password Baru</label>
                        <input type="password"
                               name="password"
                               placeholder="Masukkan password baru (minimal 4 karakter)"
                               class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none @error('password') border-rose-300 @enderror">
                        @error('password')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">Konfirmasi Password Baru</label>
                        <input type="password"
                               name="password_confirmation"
                               placeholder="Ketik ulang password baru"
                               class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('pegawai.dashboard') }}"
                   class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-sm transition-all">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Account Info Card -->
    <div class="mt-6 p-5 bg-blue-50 border border-blue-100 rounded-2xl">
        <div class="flex items-start gap-3">
            <i class="fas fa-shield-alt text-blue-600 text-lg mt-0.5"></i>
            <div>
                <h4 class="text-sm font-bold text-blue-900">Keamanan Akun</h4>
                <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                    Pastikan Anda menggunakan password yang kuat dan tidak membagikan informasi login Anda kepada siapapun.
                    Username dan password digunakan untuk mengakses sistem laundry management ini.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
