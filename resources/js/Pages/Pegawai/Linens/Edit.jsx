import { Head, Link, useForm } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import FlashMessages from '../../../Components/FlashMessages';
import { ArrowLeft, Save } from 'lucide-react';

export default function Edit({ linen }) {
    const { data, setData, put, processing, errors } = useForm({
        code: linen.code,
        nama_linen: linen.nama_linen,
        kategori: linen.kategori,
        stok: linen.stok,
        status: linen.status,
    });

    const submit = (e) => {
        e.preventDefault();
        put(route('pegawai.linens.update', linen.id));
    };

    return (
        <AppLayout title="Edit Data Linen" subtitle="Perbarui informasi linen dalam sistem inventory">
            <Head title="Edit Data Linen" />
            <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
                <FlashMessages />

                <div>
                    <Link
                        href={route('pegawai.linens')}
                        className="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800 font-semibold transition-colors"
                    >
                        <ArrowLeft className="w-4 h-4" />
                        <span>Kembali ke Pengelolaan Linen</span>
                    </Link>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-100">
                        <h3 className="text-base font-bold text-slate-800">Form Edit Linen</h3>
                        <p className="text-xs text-slate-500 mt-1">
                            Perbarui data linen: <span className="font-semibold text-teal-600">{linen.code}</span>
                        </p>
                    </div>

                    <form onSubmit={submit} className="p-6 space-y-6">
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Kode Linen <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                value={data.code}
                                onChange={e => setData('code', e.target.value)}
                                placeholder="Contoh: LN-005"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.code ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            />
                            {errors.code && <p className="mt-1.5 text-xs text-rose-600">{errors.code}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Nama Linen <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                value={data.nama_linen}
                                onChange={e => setData('nama_linen', e.target.value)}
                                placeholder="Contoh: Sprei Anak"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.nama_linen ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            />
                            {errors.nama_linen && <p className="mt-1.5 text-xs text-rose-600">{errors.nama_linen}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Kategori <span className="text-rose-500">*</span>
                            </label>
                            <select
                                value={data.kategori}
                                onChange={e => setData('kategori', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.kategori ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            >
                                <option value="">Pilih Kategori</option>
                                {['Sprei', 'Selimut', 'Pakaian', 'Handuk'].map(k => (
                                    <option key={k} value={k}>{k}</option>
                                ))}
                            </select>
                            {errors.kategori && <p className="mt-1.5 text-xs text-rose-600">{errors.kategori}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Jumlah Stok <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                value={data.stok}
                                onChange={e => setData('stok', e.target.value)}
                                min="0"
                                placeholder="0"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.stok ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            />
                            {errors.stok && <p className="mt-1.5 text-xs text-rose-600">{errors.stok}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Status <span className="text-rose-500">*</span>
                            </label>
                            <select
                                value={data.status}
                                onChange={e => setData('status', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.status ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            >
                                <option value="">Pilih Status</option>
                                {['Bersih', 'Kotor', 'Diproses', 'Rusak'].map(s => (
                                    <option key={s} value={s}>{s}</option>
                                ))}
                            </select>
                            {errors.status && <p className="mt-1.5 text-xs text-rose-600">{errors.status}</p>}
                        </div>

                        <div className="pt-6 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                            <Link
                                href={route('pegawai.linens')}
                                className="w-full sm:w-auto px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold text-center transition-colors"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold transition-all shadow-sm disabled:opacity-60"
                            >
                                <Save className="w-4 h-4" />
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
