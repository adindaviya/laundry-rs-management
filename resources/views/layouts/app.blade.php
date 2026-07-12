<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INOCARE - Laundry Management System</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js (fallbacks if needed, but imported in app.js) -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="text-slate-700 bg-slate-50/50" x-data="{ sidebarOpen: false, profileDropdownOpen: false }">

    <!-- Top Mobile Header -->
    <header class="lg:hidden flex items-center justify-between bg-white border-b border-slate-100 px-6 py-4 sticky top-0 z-40 shadow-sm">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo.png') }}" alt="Inocare Logo" class="h-8 w-auto">
            <div>
                <h1 class="text-sm font-bold text-teal-800 leading-none">INOCARE</h1>
                <span class="text-[10px] text-slate-400">Laundry Management</span>
            </div>
        </div>
        <button @click="sidebarOpen = true" class="text-slate-500 hover:text-teal-600 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </header>

    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <!-- Desktop Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-100 flex flex-col justify-between transition-transform transform -translate-x-full lg:translate-x-0 lg:static lg:h-screen lg:flex shadow-sm"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

            <div class="flex flex-col flex-1">
                <!-- Sidebar Header/Logo -->
                <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="Inocare Logo" class="h-10 w-auto">
                        <div>
                            <h2 class="text-base font-bold text-teal-800 tracking-wide leading-none">INOCARE</h2>
                            <p class="text-[10px] font-semibold text-slate-500 mt-1">Laundry Management</p>
                            <p class="text-[8px] text-slate-400">Hospital Information System</p>
                        </div>
                    </div>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Navigation Items -->
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    @if(auth()->user()->role === 'admin')
                    <!-- Admin Navigation -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-chart-pie text-lg"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.linens') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.linens') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-tshirt text-lg"></i>
                        <span>Manajemen Linen</span>
                    </a>
                    <a href="{{ route('admin.laundry') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.laundry') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-sync-alt text-lg"></i>
                        <span>Monitoring Laundry</span>
                    </a>
                    <a href="{{ route('admin.stok') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.stok') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-boxes text-lg"></i>
                        <span>Monitoring Stok</span>
                    </a>
                    <a href="{{ route('admin.distribusi') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.distribusi') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-truck text-lg"></i>
                        <span>Distribusi Linen</span>
                    </a>
                    <a href="{{ route('admin.laporan') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.laporan') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-chart-line text-lg"></i>
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('admin.mesin') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.mesin') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-cog text-lg"></i>
                        <span>Master Mesin</span>
                    </a>
                    <a href="{{ route('admin.users') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.users') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-users-cog text-lg"></i>
                        <span>Kelola User</span>
                    </a>
                    @else
                    <!-- Pegawai Navigation -->
                    <a href="{{ route('pegawai.dashboard') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('pegawai.dashboard') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-chart-pie text-lg"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('pegawai.linens') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('pegawai.linens') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-tshirt text-lg"></i>
                        <span>Pengelolaan Linen</span>
                    </a>
                    <a href="{{ route('pegawai.laundry') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('pegawai.laundry') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-sync-alt text-lg"></i>
                        <span>Proses Laundry</span>
                    </a>
                    <a href="{{ route('pegawai.stok') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('pegawai.stok') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-boxes text-lg"></i>
                        <span>Kelola Stok Linen</span>
                    </a>
                    <a href="{{ route('pegawai.distribusi') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('pegawai.distribusi') ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-truck text-lg"></i>
                        <span>Distribusi Linen</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- Sidebar Footer / Logout -->
            <div class="p-6 border-t border-slate-50 bg-slate-50/20">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-sm font-medium transition-all duration-150">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Overlay for Mobile Sidebar -->
        <div class="fixed inset-0 bg-slate-900/40 z-40 lg:hidden transition-opacity"
            x-show="sidebarOpen"
            @click="sidebarOpen = false"
            x-cloak></div>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col min-w-0 overflow-y-auto max-h-screen">
            <!-- Top Navbar (Desktop only, or common) -->
            <div class="hidden lg:flex items-center justify-between bg-white border-b border-slate-100 px-10 py-5 sticky top-0 z-30 shadow-sm/50">
                <!-- Page Title -->
                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        @yield('header_title', 'Dashboard')
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        @yield('header_subtitle', 'Monitoring & Management')
                    </p>
                </div>

                <!-- Header Actions -->
                <div class="flex items-center gap-6">
                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ profileDropdownOpen: false }">
                        <button @click="profileDropdownOpen = !profileDropdownOpen"
                            class="flex items-center gap-3 hover:opacity-85 transition-opacity focus:outline-none">
                            <div class="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold shadow-inner">
                                {{ substr(auth()->user()->name, 0, 2) }}
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-semibold text-slate-700 leading-none">{{ auth()->user()->name }}</p>
                                <span class="text-[10px] text-slate-400 font-medium capitalize mt-1 inline-block">{{ auth()->user()->role }} - Shift Pagi</span>
                            </div>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform" :class="profileDropdownOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="profileDropdownOpen"
                            @click.away="profileDropdownOpen = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-3 w-56 bg-white rounded-2xl border border-slate-100 shadow-xl py-2 z-50 overflow-hidden"
                            x-cloak>
                            <div class="px-4 py-3 border-b border-slate-50 bg-slate-50/30">
                                <p class="text-xs text-slate-400 font-medium">Masuk Sebagai</p>
                                <p class="text-sm font-bold text-slate-800 mt-0.5 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-600 hover:bg-slate-50 hover:text-teal-600 transition-colors">
                                <i class="fas fa-user-circle text-slate-400 text-base"></i>
                                <span>Profil Saya</span>
                            </a>
                            <div class="h-px bg-slate-50 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 transition-colors">
                                    <i class="fas fa-sign-out-alt text-rose-400 text-base"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Specific Content -->
            <div class="flex-1 p-6 lg:p-10">
                @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3 shadow-sm animate-fade-in" x-data="{ show: true }" x-show="show">
                    <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
                    <div class="text-sm font-medium flex-1">{{ session('success') }}</div>
                    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-800 rounded-2xl flex items-center gap-3 shadow-sm" x-data="{ show: true }" x-show="show">
                    <i class="fas fa-exclamation-circle text-rose-500 text-lg"></i>
                    <div class="text-sm font-medium flex-1">{{ session('error') }}</div>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if($errors->any() && !request()->routeIs('login'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-800 rounded-2xl flex flex-col gap-1 shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-rose-500 text-lg"></i>
                        <div class="text-sm font-bold">Terjadi Kesalahan Validasi:</div>
                    </div>
                    <ul class="list-disc list-inside text-xs mt-2 space-y-0.5 text-rose-700 pl-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @yield('content')
            </div>

            <!-- Page Footer -->
            <footer class="bg-white border-t border-slate-100 px-6 lg:px-10 py-4 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 gap-3 mt-auto">
                <p>&copy; 2026 Digital Hospital Laundry</p>
                <p>Version 2.0</p>
            </footer>
        </main>
    </div>
</body>

</html>