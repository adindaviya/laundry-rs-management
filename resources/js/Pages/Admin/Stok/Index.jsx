import { Head, Link } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Box, CheckCircle, AlertTriangle, XCircle, FileSpreadsheet, Package, History } from 'lucide-react';
import { formatDate } from '../../../utils/dateFormat';

export default function Index({ totalItem, stokAman, stokMenipis, stokHabis, items, logs }) {
    const getProgressBarColor = (status) => {
        return status === 'Habis' ? 'bg-rose-500' : 'bg-teal-500';
    };

    return (
        <AppLayout
            title="Monitoring Stok Laundry"
            subtitle="Monitoring persediaan linen dan bahan laundry"
        >
            <Head title="Monitoring Stok" />

            <div className="space-y-8 animate-fade-in">
                <div className="flex justify-end">
                    <Link
                        href={route('admin.laporan.excel')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-800 hover:bg-teal-900 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <FileSpreadsheet className="w-4 h-4" />
                        <span>Export Excel</span>
                    </Link>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Item" value={totalItem} icon={Box} color="teal" />
                    <StatCard label="Stok Aman" value={stokAman} icon={CheckCircle} color="emerald" />
                    <StatCard label="Stok Menipis" value={stokMenipis} icon={AlertTriangle} color="amber" />
                    <StatCard label="Stok Habis" value={stokHabis} icon={XCircle} color="rose" />
                </div>

                {/* Data Persediaan Laundry Section */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Data Persediaan Laundry</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Nama Item</th>
                                    <th className="py-4 px-6">Kategori</th>
                                    <th className="py-4 px-6">Stok Saat Ini</th>
                                    <th className="py-4 px-6">Minimum Stok</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6">Kapasitas</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {items.length > 0 ? (
                                    items.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 font-semibold text-slate-700">{item.nama_item}</td>
                                            <td className="py-4 px-6 text-slate-500">{item.kategori}</td>
                                            <td className="py-4 px-6 font-bold text-slate-800">
                                                {item.stok_saat_ini} {item.satuan}
                                            </td>
                                            <td className="py-4 px-6 text-slate-500">
                                                {item.minimum_stok} {item.satuan}
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={item.status} />
                                            </td>
                                            <td className="py-4 px-6 w-48">
                                                <div className="space-y-1">
                                                    <span className="text-xs font-bold text-slate-500 block">
                                                        {item.capacity_percentage}%
                                                    </span>
                                                    <div className="w-full bg-slate-100 rounded-full h-2">
                                                        <div
                                                            className={`h-2 rounded-full transition-all duration-300 ${getProgressBarColor(item.status)}`}
                                                            style={{ width: `${item.capacity_percentage}%` }}
                                                        />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="6" className="py-10 text-center text-slate-400">
                                            <Package className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data persediaan stok
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Riwayat Pergerakan Stok Section */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50 flex items-center gap-2">
                        <History className="w-5 h-5 text-teal-600" />
                        <h3 className="text-base font-bold text-slate-800">Riwayat Pergerakan Stok</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Waktu</th>
                                    <th className="py-4 px-6">Petugas / Unit</th>
                                    <th className="py-4 px-6">Aktivitas</th>
                                    <th className="py-4 px-6">Item</th>
                                    <th className="py-4 px-6">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {logs.length > 0 ? (
                                    logs.map((log) => (
                                        <tr key={log.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 text-slate-500 font-medium">
                                                {formatDate(log.created_at, 'datetime')}
                                            </td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">{log.petugas_nama}</td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={log.aktivitas} />
                                            </td>
                                            <td className="py-4 px-6 text-slate-600">
                                                {log.item?.nama_item || '-'}
                                            </td>
                                            <td className="py-4 px-6 font-bold text-slate-800">
                                                {log.jumlah} {log.item?.satuan || ''}
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="5" className="py-10 text-center text-slate-400">
                                            <History className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Belum ada riwayat pergerakan stok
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
