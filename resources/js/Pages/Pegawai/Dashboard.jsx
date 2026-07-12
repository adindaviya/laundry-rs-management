import { Head, Link } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/StatusBadge';
import { Shirt, Droplet, Truck, CheckCircle, ShoppingBasket, ListChecks, History, ChevronRight } from 'lucide-react';
import { usePage } from '@inertiajs/react';

export default function Dashboard({
    linenMasukCount,
    diprosesCount,
    selesaiCount,
    distribusiCount,
    targetProgress,
    myTasks,
    recentActivities,
}) {
    const { auth } = usePage().props;

    const processBadgeMap = {
        'Pencucian': { bg: 'bg-blue-50', text: 'text-blue-600', label: 'Pencucian' },
        'Pengeringan': { bg: 'bg-amber-50', text: 'text-amber-600', label: 'Pengeringan' },
        'Pelipatan': { bg: 'bg-purple-50', text: 'text-purple-600', label: 'Pelipatan' },
    };

    return (
        <AppLayout
            title="Dashboard Pegawai Laundry"
            subtitle="Monitoring Aktivitas Harian"
        >
            <Head title="Dashboard Pegawai" />

            <div className="space-y-8 animate-fade-in" data-aos="fade-up">
                <div className="relative overflow-hidden rounded-3xl bg-gradient-to-r from-teal-600 to-teal-800 text-white p-8 shadow-md">
                    <div className="absolute right-0 bottom-0 opacity-10 pointer-events-none translate-x-12 translate-y-12">
                        <ShoppingBasket className="w-[200px] h-[200px]" strokeWidth={1} />
                    </div>
                    <div className="relative z-10 space-y-2">
                        <h3 className="text-2xl font-bold flex items-center gap-2">
                            Selamat Datang 👋
                        </h3>
                        <h4 className="text-lg font-medium text-teal-100">
                            {auth.user?.name || 'User'}
                        </h4>
                        <p className="text-xs text-teal-50/80 font-light">
                            Pegawai Laundry Rumah Sakit
                        </p>
                    </div>
                </div>

                {/* Quick Stats Cards (4 Columns) */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {/* Linen Masuk */}
                    <div className="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                        <div className="space-y-1">
                            <span className="text-xs text-slate-400 font-semibold tracking-wider uppercase block">
                                Linen Masuk
                            </span>
                            <span className="text-3xl font-extrabold text-slate-800 block">
                                {linenMasukCount}
                            </span>
                            <span className="text-[10px] font-medium text-slate-400 block mt-0.5">
                                Hari Ini
                            </span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                            <Shirt className="w-6 h-6" />
                        </div>
                    </div>

                    {/* Diproses */}
                    <div className="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                        <div className="space-y-1">
                            <span className="text-xs text-slate-400 font-semibold tracking-wider uppercase block">
                                Diproses
                            </span>
                            <span className="text-3xl font-extrabold text-slate-800 block">
                                {diprosesCount}
                            </span>
                            <span className="text-[10px] font-medium text-slate-400 block mt-0.5">
                                Hari Ini
                            </span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                            <Droplet className="w-6 h-6" />
                        </div>
                    </div>

                    {/* Selesai */}
                    <div className="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                        <div className="space-y-1">
                            <span className="text-xs text-slate-400 font-semibold tracking-wider uppercase block">
                                Selesai
                            </span>
                            <span className="text-3xl font-extrabold text-slate-800 block">
                                {selesaiCount}
                            </span>
                            <span className="text-[10px] font-medium text-slate-400 block mt-0.5">
                                Hari Ini
                            </span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                            <CheckCircle className="w-6 h-6" />
                        </div>
                    </div>

                    {/* Distribusi */}
                    <div className="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
                        <div className="space-y-1">
                            <span className="text-xs text-slate-400 font-semibold tracking-wider uppercase block">
                                Distribusi
                            </span>
                            <span className="text-3xl font-extrabold text-slate-800 block">
                                {distribusiCount}
                            </span>
                            <span className="text-[10px] font-medium text-slate-400 block mt-0.5">
                                Hari Ini
                            </span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                            <Truck className="w-6 h-6" />
                        </div>
                    </div>
                </div>

                {/* Target Kerja Hari Ini */}
                <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
                    <div className="flex items-center justify-between mb-4">
                        <span className="text-sm font-bold text-slate-800">Target Kerja Hari Ini</span>
                        <span className="text-sm font-extrabold text-teal-600">{targetProgress}%</span>
                    </div>
                    <div className="w-full bg-slate-100 rounded-full h-3">
                        <div
                            className="bg-gradient-to-r from-teal-500 to-emerald-500 h-3 rounded-full transition-all duration-300"
                            style={{ width: `${targetProgress}%` }}
                        />
                    </div>
                </div>

                {/* Row with Two Cards */}
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    {/* Tugas Saya Hari Ini */}
                    <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm lg:col-span-8 flex flex-col justify-between">
                        <div>
                            <h3 className="text-base font-bold text-slate-800 mb-6 flex items-center gap-3">
                                <ListChecks className="w-5 h-5 text-teal-600" /> Tugas Saya Hari Ini
                            </h3>
                            <div className="overflow-x-auto">
                                <table className="w-full text-left border-collapse text-sm">
                                    <thead>
                                        <tr className="border-b border-slate-100 text-slate-400 font-semibold">
                                            <th className="pb-3 pr-4">Jenis Linen</th>
                                            <th className="pb-3 px-4">Qty</th>
                                            <th className="pb-3 pl-4">Proses</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-50">
                                        {myTasks.map((task, index) => {
                                            const badge = processBadgeMap[task.proses] || processBadgeMap['Pencucian'];
                                            return (
                                                <tr key={index}>
                                                    <td className="py-4 pr-4 font-semibold text-slate-700">
                                                        {task.jenis_linen}
                                                    </td>
                                                    <td className="py-4 px-4 font-bold text-slate-800">
                                                        {task.qty}
                                                    </td>
                                                    <td className="py-4 pl-4">
                                                        <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${badge.bg} ${badge.text}`}>
                                                            {badge.label}
                                                        </span>
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div className="mt-6 pt-4 border-t border-slate-50 flex justify-center">
                            <Link
                                href={route('pegawai.laundry')}
                                className="text-xs text-teal-600 hover:text-teal-700 font-semibold inline-flex items-center gap-2 transition-colors"
                            >
                                Lihat Semua Tugas <ChevronRight className="w-3 h-3" />
                            </Link>
                        </div>
                    </div>

                    {/* Aktivitas Terbaru */}
                    <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm lg:col-span-4 flex flex-col justify-between">
                        <div>
                            <h3 className="text-base font-bold text-slate-800 mb-6 flex items-center gap-3">
                                <History className="w-5 h-5 text-teal-600" /> Aktivitas Terbaru
                            </h3>
                            <div className="space-y-6">
                                {recentActivities.map((activity, index) => (
                                    <div key={index} className="flex items-start gap-4">
                                        <div
                                            className={`w-2.5 h-2.5 rounded-full mt-1.5 ${
                                                activity.status === 'Selesai'
                                                    ? 'bg-emerald-500'
                                                    : 'bg-amber-500 animate-pulse'
                                            }`}
                                        />
                                        <div className="flex-1 space-y-1">
                                            <p className="text-sm font-semibold text-slate-700 leading-tight">
                                                {activity.text}
                                            </p>
                                            <span className="text-[10px] text-slate-400 font-medium block">
                                                {activity.time}
                                            </span>
                                        </div>
                                        <div>
                                            {activity.status === 'Selesai' ? (
                                                <span className="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-600">
                                                    Selesai
                                                </span>
                                            ) : (
                                                <span className="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-600">
                                                    Proses
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="mt-6 pt-4 border-t border-slate-50 flex justify-center">
                            <Link
                                href={route('pegawai.linens')}
                                className="text-xs text-teal-600 hover:text-teal-700 font-semibold inline-flex items-center gap-2 transition-colors"
                            >
                                Lihat Semua Aktivitas <ChevronRight className="w-3 h-3" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
