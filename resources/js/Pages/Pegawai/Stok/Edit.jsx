import { Head, Link, useForm } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import FlashMessages from '../../../Components/FlashMessages';
import { ArrowLeft, Save } from 'lucide-react';

export default function Edit({ item }) {
    const { data, setData, put, processing, errors } = useForm({
        nama_item: item.nama_item,
        kategori: item.kategori,
        stok_saat_ini: item.stok_saat_ini,
        satuan: item.satuan,
        minimum_stok: item.minimum_stok,
        maksimum_stok: item.maksimum_stok,
    });

    const submit = (e) => {
        e.preventDefault();
        put(route('pegawai.stok.update', item.id));
    };

    return (
        <AppLayout title="Edit Item Stok" subtitle="Perbarui data item persediaan">
            <Head title="Edit Item Stok" />
            <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
                <FlashMessages />

                <div>
                    <Link
                        href={route('pegawai.stok')}
                        className="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800 font-semibold transition-colors"
                    >
                        <ArrowLeft className="w-4 h-4" />
                        <span>Kembali ke Kelola Stok</span>
                    </Link>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-100">
                        <h3 className="text-base font-bold text-slate-800">Form Edit Item Stok</h3>
                        <p className="text-xs text-slate-500 mt-1">
                            Perbarui data item: <span className="font-semibold text-teal-600">{item.nama_item}</span>
                        </p>
                    </div>

                    <form onSubmit={submit} className="p-6 space-y-6">
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Nama Item <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                value={data.nama_item}
                                onChange={e => setData('nama_item', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.nama_item ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            />
                            {errors.nama_item && <p className="mt-1.5 text-xs text-rose-600">{errors.nama_item}</p>}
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
                                {['Linen', 'Bahan Laundry', 'Perlengkapan'].map(k => (
                                    <option key={k} value={k}>{k}</option>
                                ))}
                            </select>
                            {errors.kategori && <p className="mt-1.5 text-xs text-rose-600">{errors.kategori}</p>}
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Stok Saat Ini <span className="text-rose-500">*</span>
                                </label>
                                <input
                                    type="number"
                                    value={data.stok_saat_ini}
                                    onChange={e => setData('stok_saat_ini', e.target.value)}
                                    min="0"
                                    className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.stok_saat_ini ? 'border-rose-500' : 'border-slate-200'}`}
                                    required
                                />
                                {errors.stok_saat_ini && <p className="mt-1.5 text-xs text-rose-600">{errors.stok_saat_ini}</p>}
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Satuan <span className="text-rose-500">*</span>
                                </label>
                                <select
                                    value={data.satuan}
                                    onChange={e => setData('satuan', e.target.value)}
                                    className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.satuan ? 'border-rose-500' : 'border-slate-200'}`}
                                    required
                                >
                                    <option value="">Pilih Satuan</option>
                                    {['Pcs', 'Kg', 'Liter'].map(s => (
                                        <option key={s} value={s}>{s}</option>
                                    ))}
                                </select>
                                {errors.satuan && <p className="mt-1.5 text-xs text-rose-600">{errors.satuan}</p>}
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Minimum Stok <span className="text-rose-500">*</span>
                                </label>
                                <input
                                    type="number"
                                    value={data.minimum_stok}
                                    onChange={e => setData('minimum_stok', e.target.value)}
                                    min="0"
                                    className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.minimum_stok ? 'border-rose-500' : 'border-slate-200'}`}
                                    required
                                />
                                {errors.minimum_stok && <p className="mt-1.5 text-xs text-rose-600">{errors.minimum_stok}</p>}
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Maksimum Stok <span className="text-rose-500">*</span>
                                </label>
                                <input
                                    type="number"
                                    value={data.maksimum_stok}
                                    onChange={e => setData('maksimum_stok', e.target.value)}
                                    min="1"
                                    className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.maksimum_stok ? 'border-rose-500' : 'border-slate-200'}`}
                                    required
                                />
                                {errors.maksimum_stok && <p className="mt-1.5 text-xs text-rose-600">{errors.maksimum_stok}</p>}
                            </div>
                        </div>

                        <div className="pt-6 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                            <Link
                                href={route('pegawai.stok')}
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
