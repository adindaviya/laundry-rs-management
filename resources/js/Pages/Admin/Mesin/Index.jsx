import { Head, router, Link } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Settings, CheckCircle, Wrench, XCircle, Plus, FileSpreadsheet, Search, Edit2, Trash2 } from 'lucide-react';
import { useState } from 'react';

export default function Index({ mesins, totalMesin, aktifCount, maintenanceCount, rusakCount, search: initialSearch }) {
    const [search, setSearch] = useState(initialSearch || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('admin.mesin'), { search }, { preserveState: true });
    };

    const handleDelete = (mesin) => {
        if (confirm('Apakah Anda yakin ingin menghapus mesin ini?')) {
            router.delete(route('admin.mesin.destroy', mesin.id));
        }
    };

    return (
        <AppLayout
            title="Master Mesin Laundry"
            subtitle="Data mesin laundry rumah sakit"
        >
            <Head title="Master Mesin" />

            <div className="space-y-8 animate-fade-in">
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div className="flex items-center gap-3">
                        <Link
                            href={route('admin.mesin.create')}
                            className="flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                        >
                            <Plus className="w-4 h-4" />
                            <span>Tambah Mesin</span>
                        </Link>
                        <a
                            href={route('admin.laporan.excel')}
                            className="flex items-center gap-2 px-5 py-3 bg-teal-800 hover:bg-teal-900 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                        >
                            <FileSpreadsheet className="w-4 h-4" />
                            <span>Export Excel</span>
                        </a>
                    </div>

                    <form onSubmit={handleSearch} className="w-full sm:w-80">
                        <div className="relative">
                            <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <Search className="w-4 h-4" />
                            </span>
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari mesin..."
                                className="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm"
                            />
                        </div>
                    </form>
                </div>

                {/* Stats Row */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Mesin" value={totalMesin} icon={Settings} color="blue" />
                    <StatCard label="Mesin Aktif" value={aktifCount} icon={CheckCircle} color="emerald" />
                    <StatCard label="Maintenance" value={maintenanceCount} icon={Wrench} color="amber" />
                    <StatCard label="Mesin Rusak" value={rusakCount} icon={XCircle} color="rose" />
                </div>

                {/* Table Section */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Daftar Mesin</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Kode</th>
                                    <th className="py-4 px-6">Nama Mesin</th>
                                    <th className="py-4 px-6">Jenis</th>
                                    <th className="py-4 px-6">Kapasitas</th>
                                    <th className="py-4 px-6">Lokasi</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {mesins.length > 0 ? (
                                    mesins.map((mesin) => (
                                        <tr key={mesin.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 font-semibold text-teal-600">{mesin.code}</td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">{mesin.nama_mesin}</td>
                                            <td className="py-4 px-6 text-slate-500">{mesin.jenis}</td>
                                            <td className="py-4 px-6 text-slate-800 font-medium">{mesin.kapasitas} Kg</td>
                                            <td className="py-4 px-6 text-slate-500">{mesin.lokasi}</td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={mesin.status} />
                                            </td>
                                            <td className="py-4 px-6 flex items-center justify-center gap-2">
                                                {/* Edit Button */}
                                                <Link
                                                    href={route('admin.mesin.edit', mesin.id)}
                                                    className="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors"
                                                >
                                                    <Edit2 className="w-3.5 h-3.5" />
                                                </Link>

                                                {/* Delete Button */}
                                                <button
                                                    onClick={() => handleDelete(mesin)}
                                                    className="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors"
                                                >
                                                    <Trash2 className="w-3.5 h-3.5" />
                                                </button>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="7" className="py-10 text-center text-slate-400">
                                            <Settings className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data mesin laundry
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
