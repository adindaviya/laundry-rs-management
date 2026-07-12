import { Head, useForm, usePage, Link } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Save, Info, Shield } from 'lucide-react';

export default function Edit({ user }) {
    const { data, setData, put, processing, errors } = useForm({
        name: user.name || '',
        username: user.username || '',
        password: '',
        password_confirmation: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('profile.update'));
    };

    const dashboardRoute = user.role === 'admin' ? route('admin.dashboard') : route('pegawai.dashboard');

    return (
        <AppLayout
            title="Edit Profil Saya"
            subtitle="Perbarui informasi akun Anda"
        >
            <Head title="Edit Profil" />

            <div className="max-w-2xl animate-fade-in">
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-100">
                        <div className="flex items-center gap-4">
                            <div className="w-16 h-16 rounded-full bg-teal-600 text-white flex items-center justify-center text-2xl font-bold shadow-lg uppercase">
                                {user.name?.substring(0, 2) || 'U'}
                            </div>
                            <div>
                                <h3 className="text-lg font-bold text-slate-800">Profil Saya</h3>
                                <p className="text-xs text-slate-400 mt-1">Kelola informasi akun pribadi Anda</p>
                            </div>
                        </div>
                    </div>

                    <form onSubmit={handleSubmit} className="p-6 space-y-5">
                        {/* Current Role Info (Read-only) */}
                        <div className="p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-xs text-slate-500 font-semibold uppercase tracking-wider">Role Akun</p>
                                    <p className="text-sm font-bold text-slate-800 mt-1 capitalize">{user.role}</p>
                                </div>
                                <div className={`px-3 py-1.5 rounded-lg text-xs font-bold ${
                                    user.role === 'admin' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'
                                }`}>
                                    {user.role === 'admin' ? 'Administrator' : 'Pegawai'}
                                </div>
                            </div>
                        </div>

                        {/* Nama Lengkap */}
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                placeholder="Masukkan nama lengkap"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                    errors.name ? 'border-rose-300' : 'border-slate-200'
                                }`}
                                required
                            />
                            {errors.name && (
                                <p className="text-rose-500 text-xs mt-1">{errors.name}</p>
                            )}
                        </div>

                        {/* Username */}
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Username
                            </label>
                            <input
                                type="text"
                                value={data.username}
                                onChange={(e) => setData('username', e.target.value)}
                                placeholder="Masukkan username"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                    errors.username ? 'border-rose-300' : 'border-slate-200'
                                }`}
                                required
                            />
                            {errors.username && (
                                <p className="text-rose-500 text-xs mt-1">{errors.username}</p>
                            )}
                        </div>

                        {/* Password Section */}
                        <div className="pt-4 border-t border-slate-100">
                            <h4 className="text-sm font-semibold text-slate-700 mb-3">Ubah Password (Opsional)</h4>
                            <p className="text-xs text-slate-500 mb-4 flex items-center gap-2">
                                <Info className="w-3.5 h-3.5 text-teal-500" />
                                Kosongkan jika tidak ingin mengubah password
                            </p>

                            <div className="space-y-4">
                                <div>
                                    <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                        Password Baru
                                    </label>
                                    <input
                                        type="password"
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        placeholder="Masukkan password baru (minimal 4 karakter)"
                                        className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                            errors.password ? 'border-rose-300' : 'border-slate-200'
                                        }`}
                                    />
                                    {errors.password && (
                                        <p className="text-rose-500 text-xs mt-1">{errors.password}</p>
                                    )}
                                </div>

                                <div>
                                    <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                        Konfirmasi Password Baru
                                    </label>
                                    <input
                                        type="password"
                                        value={data.password_confirmation}
                                        onChange={(e) => setData('password_confirmation', e.target.value)}
                                        placeholder="Ketik ulang password baru"
                                        className="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none"
                                    />
                                </div>
                            </div>
                        </div>

                        {/* Action Buttons */}
                        <div className="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                            <Link
                                href={dashboardRoute}
                                className="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold transition-colors"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                disabled={processing}
                                className="flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <Save className="w-4 h-4" />
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>

                {/* Account Info Card */}
                <div className="mt-6 p-5 bg-blue-50 border border-blue-100 rounded-2xl">
                    <div className="flex items-start gap-3">
                        <Shield className="text-blue-600 text-lg mt-0.5 w-5 h-5" />
                        <div>
                            <h4 className="text-sm font-bold text-blue-900">Keamanan Akun</h4>
                            <p className="text-xs text-blue-700 mt-1 leading-relaxed">
                                Pastikan Anda menggunakan password yang kuat dan tidak membagikan informasi login Anda kepada siapapun.
                                Username dan password digunakan untuk mengakses sistem laundry management ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
