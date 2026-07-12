import { Head, router } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Shirt, CheckCircle, RefreshCw, AlertTriangle, Search, Inbox } from 'lucide-react';
import { useState } from 'react';

export default function Index({ linens, totalLinen, bersihCount, diprosesCount, rusakCount, search: initialSearch }) {
    const [search, setSearch] = useState(initialSearch || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('admin.linens'), { search }, { preserveState: true });
    };

    const linenStatusMap = {
        'Bersih': { type: 'default', label: 'Bersih' },
        'Kotor': { type: 'default', label: 'Kotor' },
        'Diproses': { type: 'default', label: 'Diproses' },
        'Rusak': { type: 'default', label: 'Rusak' },
    };

    return (
        <AppLayout
            title="Linen Management Center"
            subtitle="Inventory & Control System Linen Rumah Sakit"
        >
            <Head title="Manajemen Linen" />

            <div className="space-y-8 animate-fade-in">
                {/* Top Action and Search */}
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 className="text-base font-bold text-slate-800">Data Inventaris Linen</h3>

                    <form onSubmit={handleSearch} className="w-full sm:w-80">
                        <div className="relative">
                            <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <Search className="w-4 h-4" />
                            </span>
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari ID / Nama linen..."
                                className="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm"
                            />
                        </div>
                    </form>
                </div>

                {/* Stats Row */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard
                        label="Total Linen"
                        value={totalLinen}
                        icon={Shirt}
                        color="teal"
                    />
                    <StatCard
                        label="Bersih"
                        value={bersihCount}
                        icon={CheckCircle}
                        color="emerald"
                    />
                    <StatCard
                        label="Diproses"
                        value={diprosesCount}
                        icon={RefreshCw}
                        color="blue"
                    />
                    <StatCard
                        label="Rusak"
                        value={rusakCount}
                        icon={AlertTriangle}
                        color="rose"
                    />
                </div>

                {/* Table Card */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Daftar Linen</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">ID</th>
                                    <th className="py-4 px-6">Nama Linen</th>
                                    <th className="py-4 px-6">Kategori</th>
                                    <th className="py-4 px-6">Stok</th>
                                    <th className="py-4 px-6">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {linens.length > 0 ? (
                                    linens.map((linen) => (
                                        <tr key={linen.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 font-semibold text-teal-600">
                                                {linen.code}
                                            </td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">
                                                {linen.nama_linen}
                                            </td>
                                            <td className="py-4 px-6 text-slate-500">
                                                {linen.kategori}
                                            </td>
                                            <td className="py-4 px-6 font-bold text-slate-800">
                                                {linen.stok}
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={linen.status} />
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="5" className="py-10 text-center text-slate-400">
                                            <Inbox className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data linen ditemukan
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
