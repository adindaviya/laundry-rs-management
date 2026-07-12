<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - INOCARE Laundry Management System</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0d3b4c 0%, #061c24 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: white;
        }

        .glass-input:focus {
            border-color: #06b6d4;
            background: rgba(255, 255, 255, 0.1);
            outline: none;
        }
    </style>
</head>

<body class="min-h-screen text-slate-100 flex items-center justify-center p-3 relative overflow-hidden"
    x-data="{ role: 'admin', showPassword: false }">

    <!-- Ambient background glows -->
    <div class="absolute w-[350px] h-[350px] rounded-full bg-teal-500/10 blur-[80px] top-[-10%] left-[-10%] pointer-events-none"></div>
    <div class="absolute w-[400px] h-[400px] rounded-full bg-cyan-500/10 blur-[100px] bottom-[-20%] right-[-10%] pointer-events-none"></div>

    <div class="max-w-4xl w-full grid grid-cols-1 lg:grid-cols-12 gap-6 items-center relative z-10">

        <!-- Left Side: System Info -->
        <div class="lg:col-span-7 space-y-4 pr-0 lg:pr-4 text-center lg:text-left" data-aos="fade-right">
            <!-- Icon -->
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-500/20 border border-teal-400/30 shadow-lg/50 text-teal-400 mx-auto lg:mx-0">
                <i class="fas fa-hospital-user text-xl"></i>
            </div>

            <!-- Heading -->
            <div class="space-y-2">
                <h1 class="text-2xl lg:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Hospital Laundry<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-cyan-400">Management System</span>
                </h1>
                <p class="text-slate-300 text-[11px] leading-relaxed max-w-lg mx-auto lg:mx-0 font-light">
                    Sistem monitoring dan pengelolaan laundry rumah sakit yang membantu proses pencucian, distribusi linen, pengelolaan stok, serta pemantauan operasional secara real-time.
                </p>
            </div>

            <!-- Features list -->
            <div class="flex flex-wrap justify-center lg:justify-start gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-medium backdrop-blur-sm">
                    <i class="fas fa-check text-teal-400 text-[9px]"></i> Monitoring Linen
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-medium backdrop-blur-sm">
                    <i class="fas fa-check text-teal-400 text-[9px]"></i> Tracking Laundry
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-medium backdrop-blur-sm">
                    <i class="fas fa-check text-teal-400 text-[9px]"></i> Stock Management
                </span>
            </div>
        </div>

        <!-- Right Side: Login Panel & Time -->
        <div class="lg:col-span-5 flex flex-col gap-3" data-aos="fade-left">
            <!-- Floating Time Widget -->
            <div class="glass-card rounded-xl p-2.5 text-center flex flex-col items-center justify-center">
                <div class="text-xl font-bold tracking-widest text-cyan-400" id="live-clock">
                    00.00.00
                </div>
                <div class="text-[8px] tracking-wider text-slate-400 font-semibold uppercase mt-0.5" id="live-date">
                    SENIN, 1 JANUARI 2026
                </div>
            </div>

            <!-- Login Box -->
            <div class="glass-card rounded-xl p-5 relative shadow-2xl">
                <!-- Header/Logo inside box -->
                <div class="text-center mb-5">
                    <div class="flex items-center justify-center gap-1.5 mb-1">
                        <img src="{{ asset('logo.png') }}" alt="Inocare Logo" class="h-6 w-auto">
                        <span class="text-sm font-bold text-white tracking-widest leading-none">INOCARE</span>
                    </div>
                    <h2 class="text-[11px] font-semibold text-slate-300">Laundry Management</h2>
                    <p class="text-[10px] text-slate-400 mt-0.5 font-light">Login untuk melanjutkan</p>
                </div>

                <!-- Form errors -->
                @if($errors->has('username'))
                <div class="mb-3 p-2 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-300 text-[10px] text-center flex items-center justify-center gap-1.5">
                    <i class="fas fa-exclamation-triangle text-[9px]"></i>
                    <span>{{ $errors->first('username') }}</span>
                </div>
                @endif

                <!-- Form -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-3">
                    @csrf

                    <!-- Hidden field for active role tab -->
                    <input type="hidden" name="role" :value="role">

                    <!-- Role Switcher Tab -->
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 mb-1.5 uppercase tracking-wider">Login Sebagai</label>
                        <div class="grid grid-cols-2 gap-1.5 p-1 bg-black/20 rounded-xl border border-white/5">
                            <button type="button"
                                @click="role = 'admin'"
                                :class="role === 'admin' ? 'bg-teal-600 text-white font-semibold' : 'text-slate-400 hover:text-slate-200'"
                                class="py-1.5 rounded-lg text-[10px] transition-all duration-150 flex items-center justify-center gap-1.5 focus:outline-none">
                                <i class="fas fa-user-shield text-[9px]"></i> Admin
                            </button>
                            <button type="button"
                                @click="role = 'pegawai'"
                                :class="role === 'pegawai' ? 'bg-teal-600 text-white font-semibold' : 'text-slate-400 hover:text-slate-200'"
                                class="py-1.5 rounded-lg text-[10px] transition-all duration-150 flex items-center justify-center gap-1.5 focus:outline-none">
                                <i class="fas fa-user-tag text-[9px]"></i> Pegawai
                            </button>
                        </div>
                    </div>

                    <!-- Username Field -->
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fas fa-user text-xs"></i>
                            </span>
                            <input type="text"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                class="w-full glass-input pl-9 pr-3 py-2 rounded-xl text-xs transition-all focus:ring-1 focus:ring-teal-500"
                                required>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fas fa-lock text-xs"></i>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'"
                                name="password"
                                placeholder="Masukkan password"
                                class="w-full glass-input pl-9 pr-10 py-2 rounded-xl text-xs transition-all focus:ring-1 focus:ring-teal-500"
                                required>
                            <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-white focus:outline-none">
                                <i class="fas text-xs" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember check and notification link -->
                    <div class="flex items-center justify-between text-[10px] text-slate-400">
                        <label class="flex items-center gap-1.5 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-3 h-3 rounded border-white/10 bg-white/5 text-teal-600 focus:ring-teal-500 focus:ring-offset-0">
                            <span>Ingat Saya</span>
                        </label>

                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-2.5 bg-cyan-500 hover:bg-cyan-600 active:scale-[0.98] text-white font-bold rounded-xl text-xs tracking-widest shadow-lg shadow-cyan-500/25 transition-all">
                        LOGIN
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Clock Script -->
    <script>
        const clockEl = document.getElementById('live-clock');
        const dateEl = document.getElementById('live-date');

        function updateClock() {
            const now = new Date();
            let hours = String(now.getHours()).padStart(2, '0');
            let minutes = String(now.getMinutes()).padStart(2, '0');
            let seconds = String(now.getSeconds()).padStart(2, '0');

            clockEl.textContent = `${hours}.${minutes}.${seconds}`;

            const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
            const months = [
                'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI',
                'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOPEMBER', 'DESEMBER'
            ];

            const dayName = days[now.getDay()];
            const dayNum = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();

            dateEl.textContent = `${dayName}, ${dayNum} ${monthName} ${year}`;
        }

        setInterval(updateClock, 1000);
        updateClock(); // Initial run
    </script>
</body>

</html>