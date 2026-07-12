import { Head } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Clock, Droplet, CheckCircle, Settings, Monitor, Loader2, Check } from 'lucide-react';

export default function Index({ menungguCount, diprosesCount, selesaiCount, mesinAktifCount, mesins, batches }) {
    // Mock capacity calculation for machines
    const getMachineUsage = (code, capacity) => {
        const mockPercent = code === 'MSN-001' ? 75 : (code === 'MSN-002' ? 66 : 50);
        const mockKg = Math.floor(capacity * (mockPercent / 100));
        return { mockPercent, mockKg };
    };

    const batchStatusMap = {
        'Menunggu': { bg: 'bg-slate-100', text: 'text-slate-600' },
        'Pencucian': { bg: 'bg-amber-50', text: 'text-amber-600' },
        'Pengeringan': { bg: 'bg-cyan-50', text: 'text-cyan-600' },
        'Penyetrikaan': { bg: 'bg-blue-50', text: 'text-blue-600' },
        'Selesai': { bg: 'bg-emerald-50', text: 'text-emerald-600' },
    };

    const getKeterangan = (status) => {
        if (status === 'Selesai') {
            return { icon: Check, bg: 'bg-emerald-50', text: 'text-emerald-600', label: 'Selesai' };
        } else if (status === 'Menunggu') {
            return { icon: null, bg: 'bg-slate-100', text: 'text-slate-500', label: 'Menunggu Proses' };
        } else {
            return { icon: null, bg: 'bg-amber-50', text: 'text-amber-600', label: 'Sedang Diproses' };
        }
    };

    return (
        <AppLayout
            title="Monitoring Laundry"
            subtitle="Monitoring status proses laundry linen rumah sakit"
        >
            <Head title="Monitoring Laundry" />

            <div className="space-y-8 animate-fade-in">
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard
                        label="Menunggu"
                        value={menungguCount}
                        icon={Clock}
                        color="amber"
                    />
                    <StatCard
                        label="Diproses"
                        value={diprosesCount}
                        icon={Droplet}
                        color="blue"
                    />
                    <StatCard
                        label="Selesai"
                        value={selesaiCount}
                        icon={CheckCircle}
                        color="emerald"
                    />
                    <StatCard
                        label="Mesin Aktif"
                        value={mesinAktifCount}
                        icon={Settings}
                        color="teal"
                    />
                </div>

                {/* Section: Monitoring Mesin Laundry */}
                <div className="space-y-4">
                    <h3 className="text-base font-bold text-slate-800 flex items-center gap-2">
                        <Monitor className="w-5 h-5 text-teal-600" /> Monitoring Mesin Laundry
                    </h3>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {mesins.map((mesin) => {
                            const { mockPercent, mockKg } = getMachineUsage(mesin.code, mesin.kapasitas);
                            return (
                                <div key={mesin.id} className="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                                    <div className="flex items-start justify-between">
                                        <div>
                                            <h4 className="font-bold text-slate-800 text-sm">{mesin.nama_mesin}</h4>
                                            <span className="text-[10px] text-slate-400 font-medium">
                                                Kapasitas: {mesin.kapasitas} Kg
                                            </span>
                                        </div>
                                        <span className="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-600">
                                            {mesin.status}
                                        </span>
                                    </div>

                                    <div className="space-y-2">
                                        <div className="flex items-center justify-between text-xs text-slate-500">
                                            <span>Kapasitas : {mockKg}/{mesin.kapasitas}Kg</span>
                                            <span>{mockPercent}%</span>
                                        </div>
                                        <div className="w-full bg-slate-100 rounded-full h-2">
                                            <div
                                                className="bg-teal-500 h-2 rounded-full transition-all duration-300"
                                                style={{ width: `${mockPercent}%` }}
                                            />
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>

                {/* Section: Daftar Batch Laundry */}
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
                                    <th className="py-4 px-6">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {batches.length > 0 ? (
                                    batches.map((batch) => {
                                        const statusConfig = batchStatusMap[batch.status] || batchStatusMap['Menunggu'];
                                        const keterangan = getKeterangan(batch.status);
                                        const KeteranganIcon = keterangan.icon;

                                        return (
                                            <tr key={batch.id} className="hover:bg-slate-50/30 transition-colors">
                                                <td className="py-4 px-6 font-semibold text-teal-600">
                                                    {batch.kode_batch}
                                                </td>
                                                <td className="py-4 px-6 font-semibold text-slate-700">
                                                    {batch.asal_ruangan}
                                                </td>
                                                <td className="py-4 px-6 text-slate-500">
                                                    {batch.jumlah_linen} Item
                                                </td>
                                                <td className="py-4 px-6">
                                                    <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${statusConfig.bg} ${statusConfig.text}`}>
                                                        {batch.status}
                                                    </span>
                                                </td>
                                                <td className="py-4 px-6 w-48">
                                                    <div className="space-y-1.5">
                                                        <span className="text-xs font-bold text-slate-600 block">
                                                            {batch.progress}%
                                                        </span>
                                                        <div className="w-full bg-slate-100 rounded-full h-1.5">
                                                            <div
                                                                className="bg-teal-500 h-1.5 rounded-full transition-all duration-300"
                                                                style={{ width: `${batch.progress}%` }}
                                                            />
                                                        </div>
                                                    </div>
                                                </td>
                                                <td className="py-4 px-6 text-slate-500">
                                                    {batch.duration_minutes ? (
                                                        <span className="inline-flex items-center gap-1.5">
                                                            <Clock className="w-3 h-3 text-slate-400" />
                                                            {batch.duration_minutes} menit
                                                        </span>
                                                    ) : (
                                                        <span className="inline-flex items-center gap-1.5 text-slate-300">
                                                            <Clock className="w-3 h-3" /> -
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="py-4 px-6">
                                                    <span className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ${keterangan.bg} ${keterangan.text}`}>
                                                        {KeteranganIcon && <KeteranganIcon className="w-[10px] h-[10px]" />}
                                                        {keterangan.label}
                                                    </span>
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan="7" className="py-10 text-center text-slate-400">
                                            <Loader2 className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data batch laundry
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
