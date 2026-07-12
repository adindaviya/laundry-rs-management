import { Head } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { ClipboardList, Hospital, CheckCircle, Clock, FileText, FileSpreadsheet } from 'lucide-react';
import { formatDate } from '../../../utils/dateFormat';

export default function Index({ totalBatch, totalLinen, selesaiCount, pendingCount, roomSummary, history }) {
    return (
        <AppLayout
            title="Laporan Laundry Rumah Sakit"
            subtitle="Rekapitulasi aktivitas laundry dan distribusi linen"
        >
            <Head title="Laporan" />

            <div className="space-y-8 animate-fade-in">
                <div className="flex justify-end gap-3">
                    <a
                        href={route('admin.laporan.pdf')}
                        className="flex items-center gap-2 px-5 py-3 bg-rose-600 hover:bg-rose-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <FileText className="w-4 h-4" />
                        <span>Export PDF</span>
                    </a>
                    <a
                        href={route('admin.laporan.excel')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-800 hover:bg-teal-900 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <FileSpreadsheet className="w-4 h-4" />
                        <span>Export Excel</span>
                    </a>
                </div>

                {/* Stats Row */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Batch" value={totalBatch} icon={ClipboardList} color="teal" />
                    <StatCard label="Total Linen" value={totalLinen} icon={Hospital} color="blue" />
                    <StatCard label="Selesai" value={selesaiCount} icon={CheckCircle} color="emerald" />
                    <StatCard label="Pending" value={pendingCount} icon={Clock} color="amber" />
                </div>

                {/* Tingkat Penyelesaian Laundry Progress Bar */}
                <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
                    <div className="flex items-center justify-between mb-4">
                        <span className="text-sm font-bold text-slate-800">Tingkat Penyelesaian Laundry</span>
                        <span className="text-sm font-extrabold text-teal-600">94% Batch Selesai</span>
                    </div>
                    <div className="w-full bg-slate-100 rounded-full h-3">
                        <div
                            className="bg-gradient-to-r from-teal-500 to-emerald-500 h-3 rounded-full transition-all duration-300"
                            style={{ width: '94%' }}
                        />
                    </div>
                </div>

                {/* Rekapitulasi Per Ruangan */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Rekapitulasi Per Ruangan</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Ruangan</th>
                                    <th className="py-4 px-6">Total Batch</th>
                                    <th className="py-4 px-6">Total Linen</th>
                                    <th className="py-4 px-6">Selesai</th>
                                    <th className="py-4 px-6">Pending</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {roomSummary.map((room, index) => (
                                    <tr key={index} className="hover:bg-slate-50/30 transition-colors">
                                        <td className="py-4 px-6 font-semibold text-slate-700">{room.nama}</td>
                                        <td className="py-4 px-6 font-bold text-slate-800">{room.batch}</td>
                                        <td className="py-4 px-6 text-slate-500">{room.linen}</td>
                                        <td className="py-4 px-6">
                                            <span className="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-50 text-emerald-600 font-bold text-xs">
                                                {room.selesai}
                                            </span>
                                        </td>
                                        <td className="py-4 px-6">
                                            <span className="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-50 text-amber-600 font-bold text-xs">
                                                {room.pending}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Riwayat Aktivitas Laundry */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Riwayat Aktivitas Laundry</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Kode Batch</th>
                                    <th className="py-4 px-6">Ruangan</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {history.length > 0 ? (
                                    history.map((batch) => (
                                        <tr key={batch.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 font-semibold text-teal-600">{batch.kode_batch}</td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">{batch.asal_ruangan}</td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={batch.status} />
                                            </td>
                                            <td className="py-4 px-6 text-slate-500 font-medium">
                                                {formatDate(batch.updated_at, 'short')}
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="4" className="py-10 text-center text-slate-400">
                                            <ClipboardList className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data riwayat laundry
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
