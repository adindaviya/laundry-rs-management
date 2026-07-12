import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import FlashMessages from '../../../Components/FlashMessages';
import { Boxes, Truck, CheckCircle, AlertTriangle, Plus, Search, Edit2, Trash2 } from 'lucide-react';

const STATUS_STYLES = {
    Dikirim: 'bg-blue-50 text-blue-600',
    Diterima: 'bg-emerald-50 text-emerald-600',
    Menunggu: 'bg-amber-50 text-amber-600',
};

export default function Index({ distribusis, totalDistribusi, dikirimCount, diterimaCount, menungguCount, search }) {
    const [searchVal, setSearchVal] = useState(search ?? '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('pegawai.distribusi'), { search: searchVal }, { preserveState: true, replace: true });
    };

    const handleDelete = (dist) => {
        if (confirm('Apakah Anda yakin ingin menghapus data distribusi ini?')) {
            router.delete(route('pegawai.distribusi.destroy', dist.id));
        }
    };

    return (
        <AppLayout title="Distribusi Linen" subtitle="Pengelolaan distribusi linen ke setiap unit rumah sakit">
            <Head title="Distribusi Linen" />
            <div className="space-y-8 animate-fade-in">
                <FlashMessages />

                {/* Top Action & Search */}
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <Link
                        href={route('pegawai.distribusi.create')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Distribusi Baru</span>
                    </Link>
                    <form onSubmit={handleSearch} className="w-full sm:w-80">
                        <div className="relative">
                            <Search className="absolute inset-y-0 left-3 my-auto w-4 h-4 text-slate-400" />
                            <input
                                type="text"
                                value={searchVal}
                                onChange={e => setSearchVal(e.target.value)}
                                placeholder="Cari distribusi..."
                                className="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm"
                            />
                        </div>
                    </form>
                </div>

                {/* Stats */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Distribusi" value={totalDistribusi} icon={Boxes} color="teal" />
                    <StatCard label="Dikirim" value={dikirimCount} icon={Truck} color="blue" />
                    <StatCard label="Diterima" value={diterimaCount} icon={CheckCircle} color="emerald" />
                    <StatCard label="Menunggu" value={menungguCount} icon={AlertTriangle} color="amber" />
                </div>

                {/* Table */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Daftar Distribusi Linen</h3>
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
                                    <th className="py-4 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {distribusis.length > 0 ? distribusis.map(dist => (
                                    <tr key={dist.id} className="hover:bg-slate-50/30 transition-colors">
                                        <td className="py-4 px-6 font-semibold text-teal-600">{dist.kode}</td>
                                        <td className="py-4 px-6 font-semibold text-slate-700">{dist.ruangan}</td>
                                        <td className="py-4 px-6 text-slate-500">{dist.item?.nama_item ?? '-'}</td>
                                        <td className="py-4 px-6 font-bold text-slate-800">{dist.jumlah}</td>
                                        <td className="py-4 px-6 text-slate-500">{dist.tanggal ?? '-'}</td>
                                        <td className="py-4 px-6">
                                            <span className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${STATUS_STYLES[dist.status] ?? 'bg-slate-100 text-slate-600'}`}>
                                                {dist.status}
                                            </span>
                                        </td>
                                        <td className="py-4 px-6">
                                            <div className="flex items-center justify-center gap-2">
                                                <Link
                                                    href={route('pegawai.distribusi.edit', dist.id)}
                                                    className="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors"
                                                >
                                                    <Edit2 className="w-3.5 h-3.5" />
                                                </Link>
                                                <button
                                                    onClick={() => handleDelete(dist)}
                                                    className="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors"
                                                >
                                                    <Trash2 className="w-3.5 h-3.5" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                )) : (
                                    <tr>
                                        <td colSpan="7" className="py-10 text-center text-slate-400">
                                            <Truck className="w-8 h-8 mx-auto mb-3 text-slate-300" />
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
