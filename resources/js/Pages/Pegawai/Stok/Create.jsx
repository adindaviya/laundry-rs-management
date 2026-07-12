import { Head, Link, useForm } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import FlashMessages from '../../../Components/FlashMessages';
import { ArrowLeft, Save } from 'lucide-react';

export default function Create() {
    const { data, setData, post, processing, errors } = useForm({
        nama_item: '',
        kategori: '',
        stok_saat_ini: '',
        satuan: '',
        minimum_stok: '',
        maksimum_stok: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('pegawai.stok.store'));
    };

    const field = (name, label, type = 'text', placeholder = '', opts = {}) => (
        <div>
            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                {label} <span className="text-rose-500">*</span>
            </label>
            <input
                type={type}
                value={data[name]}
                onChange={e => setData(name, e.target.value)}
                placeholder={placeholder}
                min={opts.min}
                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors[name] ? 'border-rose-500' : 'border-slate-200'}`}
                required
            />
            {errors[name] && <p className="mt-1.5 text-xs text-rose-600">{errors[name]}</p>}
        </div>
    );

    return (
        <AppLayout title="Tambah Item Stok Baru" subtitle="Tambahkan item persediaan linen dan bahan laundry">
            <Head title="Tambah Item Stok" />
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
                        <h3 className="text-base font-bold text-slate-800">Form Tambah Item Stok</h3>
                        <p className="text-xs text-slate-500 mt-1">Isi data item persediaan yang akan ditambahkan</p>
                    </div>

                    <form onSubmit={submit} className="p-6 space-y-6">
                        {field('nama_item', 'Nama Item', 'text', 'Contoh: Deterjen Wangi')}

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
                            {field('stok_saat_ini', 'Stok Awal', 'number', '0', { min: '0' })}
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
                            {field('minimum_stok', 'Minimum Stok', 'number', '0', { min: '0' })}
                            {field('maksimum_stok', 'Maksimum Stok', 'number', '100', { min: '1' })}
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
                                Simpan Item Stok
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
