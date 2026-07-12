import { Head, router, Link } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Box, CheckCircle, AlertTriangle, XCircle, Plus, Minus } from 'lucide-react';

export default function Index({ items, totalItem, stokAman, stokMenipis, stokHabis }) {
    const handleIncrement = (item) => {
        router.post(route('pegawai.stok.increment', item.id));
    };

    const handleDecrement = (item) => {
        router.post(route('pegawai.stok.decrement', item.id));
    };

    const getProgressBarColor = (status) => {
        if (status === 'Aman') return 'bg-teal-500';
        if (status === 'Menipis') return 'bg-amber-500';
        return 'bg-rose-500';
    };

    return (
        <AppLayout
            title="Kelola Stok Laundry"
            subtitle="Monitoring persediaan linen dan bahan laundry"
        >
            <Head title="Kelola Stok" />

            <div className="space-y-8 animate-fade-in">
                {/* Top Action Row */}
                <div className="flex justify-end">
                    <Link
                        href={route('pegawai.stok.create')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Tambah Stok</span>
                    </Link>
                </div>

                {/* Stats Cards Row */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard label="Total Item" value={totalItem} icon={Box} color="teal" />
                    <StatCard label="Stok Aman" value={stokAman} icon={CheckCircle} color="emerald" />
                    <StatCard label="Stok Menipis" value={stokMenipis} icon={AlertTriangle} color="amber" />
                    <StatCard label="Stok Habis" value={stokHabis} icon={XCircle} color="rose" />
                </div>

                {/* Table Section */}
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
                                    <th className="py-4 px-6 text-center">Aksi</th>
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
                                            <td className="py-4 px-6 text-center">
                                                <div className="inline-flex items-center gap-2">
                                                    {/* Increment stock */}
                                                    <button
                                                        onClick={() => handleIncrement(item)}
                                                        className="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center hover:bg-teal-100 transition-colors"
                                                    >
                                                        <Plus className="w-3.5 h-3.5" />
                                                    </button>

                                                    {/* Decrement stock */}
                                                    <button
                                                        onClick={() => handleDecrement(item)}
                                                        className="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors"
                                                    >
                                                        <Minus className="w-3.5 h-3.5" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="7" className="py-10 text-center text-slate-400">
                                            <Box className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data persediaan stok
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
