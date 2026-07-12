import { useForm } from '@inertiajs/react';
import { ArrowLeft, Save } from 'lucide-react';
import { Link } from '@inertiajs/react';

export default function MesinForm({ mesin, isEdit = false }) {
    const { data, setData, post, put, processing, errors } = useForm({
        code: mesin?.code || '',
        nama_mesin: mesin?.nama_mesin || '',
        jenis: mesin?.jenis || '',
        kapasitas: mesin?.kapasitas || '',
        lokasi: mesin?.lokasi || '',
        status: mesin?.status || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('admin.mesin.update', mesin.id));
        } else {
            post(route('admin.mesin.store'));
        }
    };

    return (
        <div className="max-w-2xl animate-fade-in">
            <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div className="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 className="text-lg font-bold text-slate-800">
                            {isEdit ? 'Form Edit Mesin' : 'Form Tambah Mesin'}
                        </h3>
                        <p className="text-xs text-slate-400 mt-1">
                            {isEdit ? 'Perbarui data mesin laundry' : 'Lengkapi data mesin laundry'}
                        </p>
                    </div>
                    <Link
                        href={route('admin.mesin')}
                        className="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition-colors"
                    >
                        <ArrowLeft className="w-3 h-3" />
                        <span>Kembali</span>
                    </Link>
                </div>

                <form onSubmit={handleSubmit} className="p-6 space-y-5">
                    {/* Kode Mesin */}
                    <div>
                        <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                            Kode Mesin
                        </label>
                        <input
                            type="text"
                            value={data.code}
                            onChange={(e) => setData('code', e.target.value)}
                            placeholder="Contoh: MSN-005"
                            className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                errors.code ? 'border-rose-300' : 'border-slate-200'
                            }`}
                            required
                        />
                        {errors.code && (
                            <p className="text-rose-500 text-xs mt-1">{errors.code}</p>
                        )}
                    </div>

                    {/* Nama Mesin */}
                    <div>
                        <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                            Nama Mesin
                        </label>
                        <input
                            type="text"
                            value={data.nama_mesin}
                            onChange={(e) => setData('nama_mesin', e.target.value)}
                            placeholder="Contoh: Washer 03"
                            className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                errors.nama_mesin ? 'border-rose-300' : 'border-slate-200'
                            }`}
                            required
                        />
                        {errors.nama_mesin && (
                            <p className="text-rose-500 text-xs mt-1">{errors.nama_mesin}</p>
                        )}
                    </div>

                    {/* Jenis Mesin */}
                    <div>
                        <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                            Jenis Mesin
                        </label>
                        <select
                            value={data.jenis}
                            onChange={(e) => setData('jenis', e.target.value)}
                            className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                errors.jenis ? 'border-rose-300' : 'border-slate-200'
                            }`}
                            required
                        >
                            <option value="">Pilih Jenis Mesin</option>
                            <option value="Mesin Cuci">Mesin Cuci</option>
                            <option value="Mesin Pengering">Mesin Pengering</option>
                            <option value="Mesin Setrika">Mesin Setrika</option>
                        </select>
                        {errors.jenis && (
                            <p className="text-rose-500 text-xs mt-1">{errors.jenis}</p>
                        )}
                    </div>

                    {/* Kapasitas and Lokasi */}
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Kapasitas (Kg)
                            </label>
                            <input
                                type="number"
                                value={data.kapasitas}
                                onChange={(e) => setData('kapasitas', e.target.value)}
                                min="1"
                                placeholder="50"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                    errors.kapasitas ? 'border-rose-300' : 'border-slate-200'
                                }`}
                                required
                            />
                            {errors.kapasitas && (
                                <p className="text-rose-500 text-xs mt-1">{errors.kapasitas}</p>
                            )}
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                Lokasi
                            </label>
                            <input
                                type="text"
                                value={data.lokasi}
                                onChange={(e) => setData('lokasi', e.target.value)}
                                placeholder="Area Pencucian"
                                className={`w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:outline-none ${
                                    errors.lokasi ? 'border-rose-300' : 'border-slate-200'
                                }`}
                                required
                            />
                            {errors.lokasi && (
                                <p className="text-rose-500 text-xs mt-1">{errors.lokasi}</p>
                            )}
                        </div>
                    </div>

                    {/* Status */}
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
                            <option value="Aktif">Aktif</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                        {errors.status && (
                            <p className="text-rose-500 text-xs mt-1">{errors.status}</p>
                        )}
                    </div>

                    {/* Action Buttons */}
                    <div className="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                        <Link
                            href={route('admin.mesin')}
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
                            <span>{isEdit ? 'Update Mesin' : 'Simpan Mesin'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}
