import { Head, router } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Truck, Box, CheckCircle, Clock, FileSpreadsheet, Search, TruckIcon } from 'lucide-react';
import { useState } from 'react';
import { formatDate } from '../../../utils/dateFormat';

export default function Index({ distribusis, totalDistribusi, dikirimCount, diterimaCount, menungguCount, search: initialSearch }) {
    const [search, setSearch] = useState(initialSearch || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('admin.distribusi'), { search }, { preserveState: true });
    };

    return (
        <AppLayout
            title="Monitoring Distribusi Linen"
            subtitle="Pengelolaan distribusi linen ke setiap unit rumah sakit"
        >
            <Head title="Monitoring Distribusi" />

            <div className="space-y-8 animate-fade-in">
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <a
                        href={route('admin.laporan.excel')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-800 hover:bg-teal-900 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <FileSpreadsheet className="w-4 h-4" />
                        <span>Export Excel</span>
                    </a>

                    <form onSubmit={handleSearch} className="w-full sm:w-80">
                        <div className="relative">
                            <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <Search className="w-4 h-4" />
                            </span>
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari distribusi..."
                                className="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm"
                            />
                        </div>
                    </form>
                </div>

                {/* Stats Cards Row */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Distribusi" value={totalDistribusi} icon={Box} color="teal" />
                    <StatCard label="Sedang Dikirim" value={dikirimCount} icon={Truck} color="blue" />
                    <StatCard label="Diterima" value={diterimaCount} icon={CheckCircle} color="emerald" />
                    <StatCard label="Menunggu" value={menungguCount} icon={Clock} color="amber" />
                </div>

                {/* Table Section */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Data Distribusi Linen</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Kode</th>
                                    <th className="py-4 px-6">Ruangan</th>
                                    <th className="py-4 px-6">Jenis Linen</th>
                                    <th className="py-4 px-6">Jumlah</th>
                                    <th className="py-4 px-6">Tanggal</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6">Status Pengiriman</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {distribusis.length > 0 ? (
                                    distribusis.map((dist) => (
                                        <tr key={dist.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 font-semibold text-teal-600">{dist.kode}</td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">{dist.ruangan}</td>
                                            <td className="py-4 px-6 text-slate-500">
                                                {dist.item?.nama_item || '-'}
                                            </td>
                                            <td className="py-4 px-6 font-bold text-slate-800">{dist.jumlah}</td>
                                            <td className="py-4 px-6 text-slate-500">
                                                {formatDate(dist.tanggal, 'date')}
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={dist.status} />
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={dist.status_pengiriman} />
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="7" className="py-10 text-center text-slate-400">
                                            <TruckIcon className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data distribusi linen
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
