import { useForm } from '@inertiajs/react';
import { ArrowLeft, Save, Info } from 'lucide-react';
import { Link } from '@inertiajs/react';

export default function UserForm({ user, isEdit = false }) {
    const { data, setData, post, put, processing, errors } = useForm({
        name: user?.name || '',
        username: user?.username || '',
        password: '',
        role: user?.role || '',
        status: user?.status || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('admin.users.update', user.id));
        } else {
            post(route('admin.users.store'));
        }
    };

    return (
        <div className="max-w-2xl animate-fade-in">
            <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div className="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 className="text-lg font-bold text-slate-800">
                            {isEdit ? 'Form Edit User' : 'Form Tambah User'}
                        </h3>
                        <p className="text-xs text-slate-400 mt-1">
                            {isEdit ? 'Perbarui data user' : 'Lengkapi data user baru'}
                        </p>
                    </div>
                    <Link
                        href={route('admin.users')}
                        className="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition-colors"
                    >
                        <ArrowLeft className="w-3 h-3" />
                        <span>Kembali</span>
                    </Link>
                </div>

                <form onSubmit={handleSubmit} className="p-6 space-y-5">
                    {/* Nama Lengkap */}
                    <div>
                        <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            placeholder="Contoh: Ahmad Fadli"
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
                            placeholder="Contoh: ahmadf"
                            className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                errors.username ? 'border-rose-300' : 'border-slate-200'
                            }`}
                            required
                        />
                        {errors.username && (
                            <p className="text-rose-500 text-xs mt-1">{errors.username}</p>
                        )}
                    </div>

                    {/* Password */}
                    <div>
                        <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                            Password
                        </label>
                        <input
                            type="password"
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                            placeholder={isEdit ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 4 karakter'}
                            className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                errors.password ? 'border-rose-300' : 'border-slate-200'
                            }`}
                            required={!isEdit}
                        />
                        {isEdit && (
                            <p className="text-xs text-slate-400 mt-1 flex items-center gap-1">
                                <Info className="w-3 h-3" />
                                Kosongkan jika tidak ingin mengubah password
                            </p>
                        )}
                        {errors.password && (
                            <p className="text-rose-500 text-xs mt-1">{errors.password}</p>
                        )}
                    </div>

                    {/* Role and Status */}
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Role
                            </label>
                            <select
                                value={data.role}
                                onChange={(e) => setData('role', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                    errors.role ? 'border-rose-300' : 'border-slate-200'
                                }`}
                                required
                            >
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="pegawai">Pegawai</option>
                            </select>
                            {errors.role && (
                                <p className="text-rose-500 text-xs mt-1">{errors.role}</p>
                            )}
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Status
                            </label>
                            <select
                                value={data.status}
                                onChange={(e) => setData('status', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                    errors.status ? 'border-rose-300' : 'border-slate-200'
                                }`}
                                required
                            >
                                <option value="">Pilih Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                            {errors.status && (
                                <p className="text-rose-500 text-xs mt-1">{errors.status}</p>
                            )}
                        </div>
                    </div>

                    {/* Action Buttons */}
                    <div className="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                        <Link
                            href={route('admin.users')}
                            className="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold transition-colors"
                        >
                            Batal
                        </Link>
                        <button
                            type="submit"
                            disabled={processing}
                            className="flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <Save className="w-4 h-4" />
                            <span>{isEdit ? 'Update User' : 'Simpan User'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}
