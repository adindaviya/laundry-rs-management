import { useState, useEffect } from 'react';
import { useForm } from '@inertiajs/react';
import { Hospital, Check, ShieldCheck, UserCheck, User, Lock, Eye, EyeOff, AlertTriangle } from 'lucide-react';
import { Head } from '@inertiajs/react';

export default function Login({ errors }) {
    const [role, setRole] = useState('admin');
    const [showPassword, setShowPassword] = useState(false);
    const [currentTime, setCurrentTime] = useState({ time: '00.00.00', date: '' });

    const { data, setData, post, processing } = useForm({
        username: '',
        password: '',
        remember: false,
        role: 'admin',
    });

    // Update role 
    useEffect(() => {
        setData('role', role);
    }, [role]);

    useEffect(() => {
        const updateClock = () => {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const time = `${hours}.${minutes}.${seconds}`;

            const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
            const months = [
                'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI',
                'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOPEMBER', 'DESEMBER'
            ];

            const dayName = days[now.getDay()];
            const dayNum = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();
            const date = `${dayName}, ${dayNum} ${monthName} ${year}`;

            setCurrentTime({ time, date });
        };

        updateClock();
        const interval = setInterval(updateClock, 1000);

        return () => clearInterval(interval);
    }, []);

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('login.post'));
    };

    return (
        <>
            <Head title="Login - INOCARE" />

            <div className="min-h-screen text-slate-100 flex items-center justify-center p-3 relative overflow-hidden"
                style={{ background: 'linear-gradient(135deg, #0d3b4c 0%, #061c24 100%)' }}>

                {/* Ambient background glows */}
                <div className="absolute w-[350px] h-[350px] rounded-full bg-teal-500/10 blur-[80px] top-[-10%] left-[-10%] pointer-events-none"></div>
                <div className="absolute w-[400px] h-[400px] rounded-full bg-cyan-500/10 blur-[100px] bottom-[-20%] right-[-10%] pointer-events-none"></div>

                <div className="max-w-4xl w-full grid grid-cols-1 lg:grid-cols-12 gap-6 items-center relative z-10">

                    {/* Left Side: System Info */}
                    <div className="lg:col-span-7 space-y-4 pr-0 lg:pr-4 text-center lg:text-left" data-aos="fade-right">
                        {/* Icon */}
                        <div className="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-teal-500/20 border border-teal-400/30 shadow-lg/50 text-teal-400 mx-auto lg:mx-0">
                            <Hospital className="w-5 h-5" />
                        </div>

                        {/* Heading */}
                        <div className="space-y-2">
                            <h1 className="text-2xl lg:text-3xl font-extrabold tracking-tight text-white leading-tight">
                                Hospital Laundry<br />
                                <span className="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-cyan-400">Management System</span>
                            </h1>
                            <p className="text-slate-300 text-[11px] leading-relaxed max-w-lg mx-auto lg:mx-0 font-light">
                                Sistem monitoring dan pengelolaan laundry rumah sakit yang membantu proses pencucian, distribusi linen, pengelolaan stok, serta pemantauan operasional secara real-time.
                            </p>
                        </div>

                        {/* Features list */}
                        <div className="flex flex-wrap justify-center lg:justify-start gap-2">
                            <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-medium backdrop-blur-sm">
                                <Check className="w-[9px] h-[9px] text-teal-400" /> Monitoring Linen
                            </span>
                            <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-medium backdrop-blur-sm">
                                <Check className="w-[9px] h-[9px] text-teal-400" /> Tracking Laundry
                            </span>
                            <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-medium backdrop-blur-sm">
                                <Check className="w-[9px] h-[9px] text-teal-400" /> Stock Management
                            </span>
                        </div>
                    </div>

                    {/* Right Side: Login Panel & Time */}
                    <div className="lg:col-span-5 flex flex-col gap-3" data-aos="fade-left">
                        {/* Floating Time Widget */}
                        <div className="glass-card rounded-xl p-2.5 text-center flex flex-col items-center justify-center"
                            style={{
                                background: 'rgba(255, 255, 255, 0.08)',
                                backdropFilter: 'blur(16px)',
                                WebkitBackdropFilter: 'blur(16px)',
                                border: '1px solid rgba(255, 255, 255, 0.1)'
                            }}>
                            <div className="text-xl font-bold tracking-widest text-cyan-400">
                                {currentTime.time}
                            </div>
                            <div className="text-[8px] tracking-wider text-slate-400 font-semibold uppercase mt-0.5">
                                {currentTime.date}
                            </div>
                        </div>

                        {/* Login Box */}
                        <div className="glass-card rounded-xl p-5 relative shadow-2xl"
                            style={{
                                background: 'rgba(255, 255, 255, 0.08)',
                                backdropFilter: 'blur(16px)',
                                WebkitBackdropFilter: 'blur(16px)',
                                border: '1px solid rgba(255, 255, 255, 0.1)'
                            }}>
                            {/* Header/Logo inside box */}
                            <div className="text-center mb-5">
                                <div className="flex items-center justify-center gap-1.5 mb-1">
                                    <img src="/logo.png" alt="Inocare Logo" className="h-6 w-auto" />
                                    <span className="text-sm font-bold text-white tracking-widest leading-none">INOCARE</span>
                                </div>
                                <h2 className="text-[11px] font-semibold text-slate-300">Laundry Management</h2>
                                <p className="text-[10px] text-slate-400 mt-0.5 font-light">Login untuk melanjutkan</p>
                            </div>

                            {/* Form errors */}
                            {errors?.username && (
                                <div className="mb-3 p-2 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-300 text-[10px] text-center flex items-center justify-center gap-1.5">
                                    <AlertTriangle className="w-[9px] h-[9px]" />
                                    <span>{errors.username}</span>
                                </div>
                            )}

                            {/* Form */}
                            <form onSubmit={handleSubmit} className="space-y-3">
                                {/* Role Switcher Tab */}
                                <div>
                                    <label className="block text-[10px] font-semibold text-slate-400 mb-1.5 uppercase tracking-wider">
                                        Login Sebagai
                                    </label>
                                    <div className="grid grid-cols-2 gap-1.5 p-1 bg-black/20 rounded-xl border border-white/5">
                                        <button
                                            type="button"
                                            onClick={() => setRole('admin')}
                                            className={`py-1.5 rounded-lg text-[10px] transition-all duration-150 flex items-center justify-center gap-1.5 focus:outline-none ${
                                                role === 'admin'
                                                    ? 'bg-teal-600 text-white font-semibold'
                                                    : 'text-slate-400 hover:text-slate-200'
                                            }`}
                                        >
                                            <ShieldCheck className="w-[9px] h-[9px]" /> Admin
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setRole('pegawai')}
                                            className={`py-1.5 rounded-lg text-[10px] transition-all duration-150 flex items-center justify-center gap-1.5 focus:outline-none ${
                                                role === 'pegawai'
                                                    ? 'bg-teal-600 text-white font-semibold'
                                                    : 'text-slate-400 hover:text-slate-200'
                                            }`}
                                        >
                                            <UserCheck className="w-[9px] h-[9px]" /> Pegawai
                                        </button>
                                    </div>
                                </div>

                                {/* Username Field */}
                                <div className="space-y-1.5">
                                    <label className="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                                        Username
                                    </label>
                                    <div className="relative">
                                        <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                            <User className="w-3 h-3" />
                                        </span>
                                        <input
                                            type="text"
                                            value={data.username}
                                            onChange={(e) => setData('username', e.target.value)}
                                            placeholder="Masukkan username"
                                            className="w-full pl-9 pr-3 py-2 rounded-xl text-xs transition-all focus:ring-1 focus:ring-teal-500 focus:outline-none"
                                            style={{
                                                background: 'rgba(255, 255, 255, 0.05)',
                                                border: '1px solid rgba(255, 255, 255, 0.15)',
                                                color: 'white'
                                            }}
                                            onFocus={(e) => {
                                                e.target.style.borderColor = '#06b6d4';
                                                e.target.style.background = 'rgba(255, 255, 255, 0.1)';
                                            }}
                                            onBlur={(e) => {
                                                e.target.style.borderColor = 'rgba(255, 255, 255, 0.15)';
                                                e.target.style.background = 'rgba(255, 255, 255, 0.05)';
                                            }}
                                            required
                                        />
                                    </div>
                                </div>

                                {/* Password Field */}
                                <div className="space-y-1.5">
                                    <label className="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                                        Password
                                    </label>
                                    <div className="relative">
                                        <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                            <Lock className="w-3 h-3" />
                                        </span>
                                        <input
                                            type={showPassword ? 'text' : 'password'}
                                            value={data.password}
                                            onChange={(e) => setData('password', e.target.value)}
                                            placeholder="Masukkan password"
                                            className="w-full pl-9 pr-10 py-2 rounded-xl text-xs transition-all focus:ring-1 focus:ring-teal-500 focus:outline-none"
                                            style={{
                                                background: 'rgba(255, 255, 255, 0.05)',
                                                border: '1px solid rgba(255, 255, 255, 0.15)',
                                                color: 'white'
                                            }}
                                            onFocus={(e) => {
                                                e.target.style.borderColor = '#06b6d4';
                                                e.target.style.background = 'rgba(255, 255, 255, 0.1)';
                                            }}
                                            onBlur={(e) => {
                                                e.target.style.borderColor = 'rgba(255, 255, 255, 0.15)';
                                                e.target.style.background = 'rgba(255, 255, 255, 0.05)';
                                            }}
                                            required
                                        />
                                        <button
                                            type="button"
                                            onClick={() => setShowPassword(!showPassword)}
                                            className="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-white focus:outline-none"
                                        >
                                            {showPassword ? (
                                                <EyeOff className="w-3 h-3" />
                                            ) : (
                                                <Eye className="w-3 h-3" />
                                            )}
                                        </button>
                                    </div>
                                </div>

                                {/* Remember check */}
                                <div className="flex items-center justify-between text-[10px] text-slate-400">
                                    <label className="flex items-center gap-1.5 cursor-pointer select-none">
                                        <input
                                            type="checkbox"
                                            checked={data.remember}
                                            onChange={(e) => setData('remember', e.target.checked)}
                                            className="w-3 h-3 rounded border-white/10 bg-white/5 text-teal-600 focus:ring-teal-500 focus:ring-offset-0"
                                        />
                                        <span>Ingat Saya</span>
                                    </label>
                                </div>

                                {/* Submit Button */}
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="w-full py-2.5 bg-cyan-500 hover:bg-cyan-600 active:scale-[0.98] text-white font-bold rounded-xl text-xs tracking-widest shadow-lg shadow-cyan-500/25 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    {processing ? 'LOADING...' : 'LOGIN'}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
