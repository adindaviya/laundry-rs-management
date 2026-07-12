import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import FlashMessages from '../../../Components/FlashMessages';
import { Clock, Droplets, CheckCircle, Settings, Play, RefreshCw, X } from 'lucide-react';

const BATCH_STATUS_STYLES = {
    Menunggu: 'bg-slate-100 text-slate-600',
    Pencucian: 'bg-amber-50 text-amber-600',
    Pengeringan: 'bg-cyan-50 text-cyan-600',
    Penyetrikaan: 'bg-blue-50 text-blue-600',
    Selesai: 'bg-emerald-50 text-emerald-600',
};

export default function Index({ menungguCount, diprosesCount, selesaiCount, mesinAktifCount, mesins, batches }) {
    const [modalOpen, setModalOpen] = useState(false);
    const [selectedBatch, setSelectedBatch] = useState(null);
    const [selectedMesinId, setSelectedMesinId] = useState('');

    const openModal = (batch) => {
        setSelectedBatch(batch);
        setSelectedMesinId(mesins[0]?.id?.toString() ?? '');
        setModalOpen(true);
    };

    const handleStart = (e) => {
        e.preventDefault();
        if (!selectedBatch || !selectedMesinId) return;
        router.post(route('pegawai.laundry.start', selectedBatch.id), { mesin_id: selectedMesinId }, {
            onSuccess: () => setModalOpen(false),
        });
    };

    const handleNext = (batch) => {
        router.post(route('pegawai.laundry.next', batch.id));
    };

    const getMockPercent = (mesin) => {
        const idx = mesins.findIndex(m => m.id === mesin.id);
        return [75, 66, 50][idx] ?? 50;
    };

    return (
        <AppLayout title="Laundry Process Center" subtitle="Monitoring & Control System Laundry Rumah Sakit">
            <Head title="Proses Laundry" />
            <div className="space-y-8 animate-fade-in">
                <FlashMessages />

                {/* Stats */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Menunggu" value={menungguCount} icon={Clock} color="amber" />
                    <StatCard label="Diproses" value={diprosesCount} icon={Droplets} color="blue" />
                    <StatCard label="Selesai" value={selesaiCount} icon={CheckCircle} color="emerald" />
                    <StatCard label="Mesin Aktif" value={mesinAktifCount} icon={Settings} color="teal" />
                </div>

                {/* Monitoring Mesin */}
                <div className="space-y-4">
                    <h3 className="text-base font-bold text-slate-800 flex items-center gap-2">
                        <Settings className="w-4 h-4 text-teal-600" />
                        Monitoring Mesin Laundry
                    </h3>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {mesins.map((mesin) => {
                            const pct = getMockPercent(mesin);
                            const kg = Math.round(mesin.kapasitas * pct / 100);
                            return (
                                <div key={mesin.id} className="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                                    <div className="flex items-start justify-between">
                                        <div>
                                            <h4 className="font-bold text-slate-800 text-sm">{mesin.nama_mesin}</h4>
                                            <span className="text-[10px] text-slate-400 font-medium">Kapasitas: {mesin.kapasitas} Kg</span>
                                        </div>
                                        <span className="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-600">
                                            {mesin.status}
                                        </span>
                                    </div>
                                    <div className="space-y-2">
                                        <div className="flex items-center justify-between text-xs text-slate-500">
                                            <span>Kapasitas : {kg}/{mesin.kapasitas}Kg</span>
                                            <span>{pct}%</span>
                                        </div>
                                        <div className="w-full bg-slate-100 rounded-full h-2">
                                            <div className="bg-teal-500 h-2 rounded-full" style={{ width: `${pct}%` }} />
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>

                {/* Batch Table */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Daftar Batch Laundry</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Kode Batch</th>
                                    <th className="py-4 px-6">Asal Ruangan</th>
                                    <th className="py-4 px-6">Jumlah Linen</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6">Progress</th>
                                    <th className="py-4 px-6">Durasi</th>
                                    <th className="py-4 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {batches.length > 0 ? batches.map(batch => (
                                    <tr key={batch.id} className="hover:bg-slate-50/30 transition-colors">
                                        <td className="py-4 px-6 font-semibold text-teal-600">{batch.kode_batch}</td>
                                        <td className="py-4 px-6 font-semibold text-slate-700">{batch.asal_ruangan}</td>
                                        <td className="py-4 px-6 text-slate-500">{batch.jumlah_linen} Item</td>
                                        <td className="py-4 px-6">
                                            <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${BATCH_STATUS_STYLES[batch.status] ?? ''}`}>
                                                {batch.status}
                                            </span>
                                        </td>
                                        <td className="py-4 px-6 w-48">
                                            <div className="space-y-1.5">
                                                <span className="text-xs font-bold text-slate-600 block">{batch.progress}%</span>
                                                <div className="w-full bg-slate-100 rounded-full h-1.5">
                                                    <div
                                                        className="bg-teal-500 h-1.5 rounded-full transition-all duration-300"
                                                        style={{ width: `${batch.progress}%` }}
                                                    />
                                                </div>
                                            </div>
                                        </td>
                                        <td className="py-4 px-6 text-slate-500">
                                            {batch.duration_minutes
                                                ? <span className="inline-flex items-center gap-1.5"><Clock className="w-3.5 h-3.5 text-slate-400" />{batch.duration_minutes} menit</span>
                                                : <span className="text-slate-300">-</span>
                                            }
                                        </td>
                                        <td className="py-4 px-6 text-center">
                                            {batch.status === 'Menunggu' ? (
                                                <button
                                                    onClick={() => openModal(batch)}
                                                    className="inline-flex items-center justify-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition-all shadow-sm"
                                                >
                                                    <Play className="w-3 h-3" />
                                                    <span>Mulai</span>
                                                </button>
                                            ) : batch.status === 'Selesai' ? (
                                                <span className="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 text-emerald-600 text-xs font-bold rounded-xl border border-emerald-100">
                                                    <CheckCircle className="w-3.5 h-3.5" />
                                                    <span>Selesai</span>
                                                </span>
                                            ) : (
                                                <button
                                                    onClick={() => handleNext(batch)}
                                                    className="inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition-all shadow-sm"
                                                >
                                                    <RefreshCw className="w-3 h-3" />
                                                    <span>Next</span>
                                                </button>
                                            )}
                                        </td>
                                    </tr>
                                )) : (
                                    <tr>
                                        <td colSpan="7" className="py-10 text-center text-slate-400">
                                            <RefreshCw className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data batch laundry
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {/* Start Batch Modal */}
            {modalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/50 backdrop-blur-sm">
                    <div className="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden border border-slate-100">
                        <div className="p-6 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 className="text-base font-bold text-slate-800">Mulai Proses Batch</h3>
                                <p className="text-xs text-slate-400 mt-0.5">
                                    Alokasikan mesin untuk Batch{' '}
                                    <span className="font-semibold text-teal-600">{selectedBatch?.kode_batch}</span>
                                </p>
                            </div>
                            <button onClick={() => setModalOpen(false)} className="text-slate-400 hover:text-slate-600">
                                <X className="w-5 h-5" />
                            </button>
                        </div>
                        <form onSubmit={handleStart} className="p-6 space-y-4">
                            <div>
                                <label className="block text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wider">
                                    Pilih Mesin Laundry
                                </label>
                                <select
                                    value={selectedMesinId}
                                    onChange={e => setSelectedMesinId(e.target.value)}
                                    className="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:ring-1 focus:ring-teal-500 focus:outline-none"
                                    required
                                >
                                    {mesins.map(m => (
                                        <option key={m.id} value={m.id}>
                                            {m.nama_mesin} ({m.jenis} - Kapasitas: {m.kapasitas} Kg)
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="pt-4 flex items-center justify-end gap-3 border-t border-slate-100 mt-6">
                                <button
                                    type="button"
                                    onClick={() => setModalOpen(false)}
                                    className="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-semibold"
                                >
                                    Mulai Proses
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
