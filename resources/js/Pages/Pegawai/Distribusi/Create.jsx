import { Head, Link, useForm } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import FlashMessages from '../../../Components/FlashMessages';
import { ArrowLeft, Send } from 'lucide-react';

const today = new Date().toISOString().split('T')[0];

export default function Create({ stokItems }) {
    const { data, setData, post, processing, errors } = useForm({
        kode: '',
        ruangan: '',
        stok_item_id: '',
        jumlah: '',
        tanggal: today,
        status: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('pegawai.distribusi.store'));
    };

    return (
        <AppLayout title="Distribusi Linen Baru" subtitle="Buat distribusi linen ke unit rumah sakit">
            <Head title="Distribusi Linen Baru" />
            <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
                <FlashMessages />

                <div>
                    <Link
                        href={route('pegawai.distribusi')}
                        className="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800 font-semibold transition-colors"
                    >
                        <ArrowLeft className="w-4 h-4" />
                        <span>Kembali ke Distribusi Linen</span>
                    </Link>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-100">
                        <h3 className="text-base font-bold text-slate-800">Form Distribusi Linen Baru</h3>
                        <p className="text-xs text-slate-500 mt-1">Isi data distribusi linen ke unit/ruangan rumah sakit</p>
                    </div>

                    <form onSubmit={submit} className="p-6 space-y-6">
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Kode Distribusi <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                value={data.kode}
                                onChange={e => setData('kode', e.target.value)}
                                placeholder="Contoh: DST-004"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.kode ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            />
                            {errors.kode && <p className="mt-1.5 text-xs text-rose-600">{errors.kode}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Ruangan / Unit RS <span className="text-rose-500">*</span>
                            </label>
                            <select
                                value={data.ruangan}
                                onChange={e => setData('ruangan', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.ruangan ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            >
                                <option value="">Pilih Ruangan</option>
                                {['ICU', 'IGD', 'Rawat Inap', 'Kamar Operasi'].map(r => (
                                    <option key={r} value={r}>{r}</option>
                                ))}
                            </select>
                            {errors.ruangan && <p className="mt-1.5 text-xs text-rose-600">{errors.ruangan}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Linen yang Didistribusikan <span className="text-rose-500">*</span>
                            </label>
                            <select
                                value={data.stok_item_id}
                                onChange={e => setData('stok_item_id', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.stok_item_id ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            >
                                <option value="">Pilih Linen</option>
                                {stokItems.map(item => (
                                    <option key={item.id} value={item.id}>
                                        {item.nama_item} (Stok: {item.stok_saat_ini} {item.satuan})
                                    </option>
                                ))}
                            </select>
                            {errors.stok_item_id && <p className="mt-1.5 text-xs text-rose-600">{errors.stok_item_id}</p>}
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Jumlah <span className="text-rose-500">*</span>
                                </label>
                                <input
                                    type="number"
                                    value={data.jumlah}
                                    onChange={e => setData('jumlah', e.target.value)}
                                    min="1"
                                    placeholder="1"
                                    className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.jumlah ? 'border-rose-500' : 'border-slate-200'}`}
                                    required
                                />
                                {errors.jumlah && <p className="mt-1.5 text-xs text-rose-600">{errors.jumlah}</p>}
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Tanggal <span className="text-rose-500">*</span>
                                </label>
                                <input
                                    type="date"
                                    value={data.tanggal}
                                    onChange={e => setData('tanggal', e.target.value)}
                                    className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.tanggal ? 'border-rose-500' : 'border-slate-200'}`}
                                    required
                                />
                                {errors.tanggal && <p className="mt-1.5 text-xs text-rose-600">{errors.tanggal}</p>}
                            </div>
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Status Awal <span className="text-rose-500">*</span>
                            </label>
                            <select
                                value={data.status}
                                onChange={e => setData('status', e.target.value)}
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none transition-all ${errors.status ? 'border-rose-500' : 'border-slate-200'}`}
                                required
                            >
                                <option value="">Pilih Status</option>
                                {['Menunggu', 'Dikirim', 'Diterima'].map(s => (
                                    <option key={s} value={s}>{s}</option>
                                ))}
                            </select>
                            {errors.status && <p className="mt-1.5 text-xs text-rose-600">{errors.status}</p>}
                        </div>

                        <div className="pt-6 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                            <Link
                                href={route('pegawai.distribusi')}
                                className="w-full sm:w-auto px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold text-center transition-colors"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold transition-all shadow-sm disabled:opacity-60"
                            >
                                <Send className="w-4 h-4" />
                                Kirim Distribusi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
