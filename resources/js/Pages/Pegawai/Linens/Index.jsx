import { Head, Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import FlashMessages from '../../../Components/FlashMessages';
import { Shirt, CheckCircle, RefreshCw, AlertTriangle, Plus, Search, Edit2, Trash2 } from 'lucide-react';

const STATUS_CLASSES = {
    Bersih: 'bg-emerald-50 text-emerald-600',
    Kotor: 'bg-amber-50 text-amber-600',
    Diproses: 'bg-blue-50 text-blue-600',
    Rusak: 'bg-rose-50 text-rose-600',
};

export default function Index({ linens, totalLinen, bersihCount, diprosesCount, rusakCount, search }) {
    const [searchVal, setSearchVal] = useState(search ?? '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('pegawai.linens'), { search: searchVal }, { preserveState: true, replace: true });
    };

    const handleStatusChange = (linen, status) => {
        router.patch(route('pegawai.linens.status', linen.id), { status });
    };

    const handleDelete = (linen) => {
        if (confirm('Apakah Anda yakin ingin menghapus linen ini?')) {
            router.delete(route('pegawai.linens.destroy', linen.id));
        }
    };

    return (
        <AppLayout title="Pengelolaan Linen" subtitle="Inventory & Control System Linen Rumah Sakit">
            <Head title="Pengelolaan Linen" />
            <div className="space-y-8 animate-fade-in">
                <FlashMessages />

                {/* Top Action & Search */}
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <Link
                        href={route('pegawai.linens.create')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Tambah Linen</span>
                    </Link>
                    <form onSubmit={handleSearch} className="w-full sm:w-80">
                        <div className="relative">
                            <Search className="absolute inset-y-0 left-3 my-auto w-4 h-4 text-slate-400" />
                            <input
                                type="text"
                                value={searchVal}
                                onChange={e => setSearchVal(e.target.value)}
                                placeholder="Cari ID / Nama linen..."
                                className="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm"
                            />
                        </div>
                    </form>
                </div>

                {/* Stats */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Linen" value={totalLinen} icon={Shirt} color="teal" />
                    <StatCard label="Bersih" value={bersihCount} icon={CheckCircle} color="emerald" />
                    <StatCard label="Diproses" value={diprosesCount} icon={RefreshCw} color="blue" />
                    <StatCard label="Rusak" value={rusakCount} icon={AlertTriangle} color="rose" />
                </div>

                {/* Table */}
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
                                    <th className="py-4 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {linens.length > 0 ? linens.map(linen => (
                                    <tr key={linen.id} className="hover:bg-slate-50/30 transition-colors">
                                        <td className="py-4 px-6 font-semibold text-teal-600">{linen.code}</td>
                                        <td className="py-4 px-6 font-semibold text-slate-700">{linen.nama_linen}</td>
                                        <td className="py-4 px-6 text-slate-500">{linen.kategori}</td>
                                        <td className="py-4 px-6 font-bold text-slate-800">{linen.stok}</td>
                                        <td className="py-4 px-6">
                                            <select
                                                value={linen.status}
                                                onChange={e => handleStatusChange(linen, e.target.value)}
                                                className={`px-3 py-1.5 rounded-full text-xs font-semibold border-0 cursor-pointer focus:ring-2 focus:ring-offset-1 focus:ring-teal-500 ${STATUS_CLASSES[linen.status] ?? ''}`}
                                            >
                                                {['Bersih', 'Kotor', 'Diproses', 'Rusak'].map(s => (
                                                    <option key={s} value={s}>{s}</option>
                                                ))}
                                            </select>
                                        </td>
                                        <td className="py-4 px-6">
                                            <div className="flex items-center justify-center gap-2">
                                                <Link
                                                    href={route('pegawai.linens.edit', linen.id)}
                                                    className="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-colors"
                                                >
                                                    <Edit2 className="w-3.5 h-3.5" />
                                                </Link>
                                                <button
                                                    onClick={() => handleDelete(linen)}
                                                    className="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors"
                                                >
                                                    <Trash2 className="w-3.5 h-3.5" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                )) : (
                                    <tr>
                                        <td colSpan="6" className="py-10 text-center text-slate-400">
                                            <Shirt className="w-8 h-8 mx-auto mb-3 text-slate-300" />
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
