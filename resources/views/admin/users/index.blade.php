@extends('layouts.app')

@section('header_title', 'User Management Center')
@section('header_subtitle', 'Manajemen Akun Pengguna Sistem Laundry')

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Top Search and Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <form action="{{ route('admin.users') }}" method="GET" class="w-full sm:w-80 order-2 sm:order-1">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}"
                       placeholder="Cari user..." 
                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm">
            </div>
        </form>

        <a href="{{ route('admin.users.create') }}" class="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all order-1 sm:order-2 ml-auto">
            <i class="fas fa-user-plus"></i>
            <span>Tambah User</span>
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total User -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Total User</span>
                <span class="text-2xl font-extrabold text-slate-800 block">{{ $totalUser }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <!-- Admin -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Admin</span>
                <span class="text-2xl font-extrabold text-rose-600 block">{{ $adminCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>

        <!-- Pegawai -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Pegawai</span>
                <span class="text-2xl font-extrabold text-emerald-600 block">{{ $pegawaiCount }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-user-tag"></i>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6 w-16">No</th>
                        <th class="py-4 px-6">Nama</th>
                        <th class="py-4 px-6">Username</th>
                        <th class="py-4 px-6">Role</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $index => $u)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 text-slate-400 font-semibold">{{ $index + 1 }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $u->name }}</td>
                            <td class="py-4 px-6 text-slate-500 font-medium">{{ $u->username }}</td>
                            <td class="py-4 px-6">
                                @if($u->role === 'admin')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-600">Admin</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-600">Pegawai</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($u->status === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 flex items-center justify-center gap-2">
                                <!-- Edit Button -->
                                <a href="{{ route('admin.users.edit', $u) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                
                                <!-- Prevent deleting logged in user -->
                                @if(auth()->id() !== $u->id)
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="w-8 h-8 rounded-lg bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                <i class="fas fa-users text-3xl mb-3 block"></i>
                                Tidak ada data pengguna
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
