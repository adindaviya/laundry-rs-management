import { Head } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import StatCard from '../../Components/StatCard';
import StatusBadge from '../../Components/StatusBadge';
import ProgressBar from '../../Components/ProgressBar';
import { Shirt, Droplet, Truck, CheckCircle, AlertTriangle, Settings, History } from 'lucide-react';
import { Bar } from 'react-chartjs-2';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
} from 'chart.js';

// Register Chart.js components
ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend
);

export default function Dashboard({
    totalOrderHariIni,
    totalDiproses,
    totalDistribusi,
    slaRate,
    mesins,
    latestOrders,
    productionData,
}) {
    // Chart.js data configuration
    const chartData = {
        labels: productionData.hours,
        datasets: [
            {
                label: 'Masuk (Linen)',
                data: productionData.in,
                backgroundColor: '#0d9488', // teal-600
                borderRadius: 6,
                barPercentage: 0.6,
                categoryPercentage: 0.5,
            },
            {
                label: 'Keluar (Linen)',
                data: productionData.out,
                backgroundColor: '#2dd4bf', // teal-400
                borderRadius: 6,
                barPercentage: 0.6,
                categoryPercentage: 0.5,
            },
        ],
    };

    // Chart.js options
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    font: {
                        family: 'Poppins',
                        size: 11,
                    },
                    usePointStyle: true,
                    pointStyle: 'circle',
                },
            },
        },
        scales: {
            x: {
                grid: {
                    display: false,
                },
                ticks: {
                    font: {
                        family: 'Poppins',
                        size: 10,
                    },
                },
            },
            y: {
                grid: {
                    color: '#f1f5f9',
                },
                ticks: {
                    font: {
                        family: 'Poppins',
                        size: 10,
                    },
                },
            },
        },
    };

    return (
        <AppLayout
            title="Laundry Management Center"
            subtitle="Operasional Linen Rumah Sakit"
        >
            <Head title="Dashboard Admin" />

            <div className="space-y-8 animate-fade-in" data-aos="fade-up">
                {/* Top Stats Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <StatCard
                        label="Order Hari Ini"
                        value={totalOrderHariIni}
                        icon={Shirt}
                        color="emerald"
                    />
                    <StatCard
                        label="Diproses"
                        value={totalDiproses}
                        icon={Droplet}
                        color="amber"
                    />
                    <StatCard
                        label="Distribusi"
                        value={totalDistribusi}
                        icon={Truck}
                        color="blue"
                    />
                    <StatCard
                        label="SLA"
                        value={`${slaRate}%`}
                        icon={CheckCircle}
                        color="teal"
                    />
                </div>

                {/* Warnings / Maintenance alerts */}
                <div className="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm space-y-2">
                    <div className="flex items-center gap-3 text-sm font-semibold text-rose-600">
                        <AlertTriangle className="w-4 h-4" />
                        <span>8 order melebihi SLA distribusi</span>
                    </div>
                    <div className="flex items-center gap-3 text-sm font-semibold text-amber-600">
                        <Settings className="w-4 h-4" />
                        <span>Setrika Roll sedang maintenance</span>
                    </div>
                </div>

                {/* Mid Section: Chart and Statuses */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Monitoring Produksi (Chart.js) */}
                    <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm lg:col-span-2">
                        <h3 className="text-base font-bold text-slate-800 mb-6">Monitoring Produksi</h3>
                        <div className="h-64 relative">
                            <Bar data={chartData} options={chartOptions} />
                        </div>
                    </div>

                    {/* Status Mesin & Indikator Operasional */}
                    <div className="space-y-6 lg:col-span-1">
                        {/* Card: Status Mesin */}
                        <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4">
                            <h3 className="text-sm font-bold text-slate-800">Status Mesin</h3>
                            <div className="divide-y divide-slate-50">
                                {mesins.map((mesin) => (
                                    <div
                                        key={mesin.id}
                                        className="flex items-center justify-between py-2 text-xs"
                                    >
                                        <span className="font-medium text-slate-600">
                                            {mesin.nama_mesin}
                                        </span>
                                        <StatusBadge status={mesin.status} type="machine" />
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Card: Indikator Operasional */}
                        <div className="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4">
                            <h3 className="text-sm font-bold text-slate-800">Indikator Operasional</h3>
                            <div className="space-y-3.5">
                                <ProgressBar label="SLA" value={96} color="emerald" />
                                <ProgressBar label="Utilisasi" value={78} color="blue" />
                                <ProgressBar label="Downtime" value={4} color="rose" />
                            </div>
                        </div>
                    </div>
                </div>

                {/* Section: Order Laundry Terbaru */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-slate-50">
                        <h3 className="text-base font-bold text-slate-800">Order Laundry Terbaru</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6">Order</th>
                                    <th className="py-4 px-6">Ruangan</th>
                                    <th className="py-4 px-6">Linen</th>
                                    <th className="py-4 px-6">Berat</th>
                                    <th className="py-4 px-6">Priority</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6">SLA</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {latestOrders.length > 0 ? (
                                    latestOrders.map((order) => (
                                        <tr
                                            key={order.id}
                                            className="hover:bg-slate-50/30 transition-colors"
                                        >
                                            <td className="py-4 px-6 font-semibold text-teal-600">
                                                {order.kode_order}
                                            </td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">
                                                {order.ruangan}
                                            </td>
                                            <td className="py-4 px-6 text-slate-500">
                                                {order.linen_type}
                                            </td>
                                            <td className="py-4 px-6 text-slate-800 font-medium">
                                                {order.berat} Kg
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge
                                                    status={order.priority}
                                                    type="priority"
                                                />
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={order.status} />
                                            </td>
                                            <td className="py-4 px-6 text-slate-500 font-medium">
                                                {order.status === 'Selesai'
                                                    ? 'Sesuai'
                                                    : `${order.sla_limit_hours} Jam`}
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td
                                            colSpan="7"
                                            className="py-10 text-center text-slate-400"
                                        >
                                            <History className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data order terbaru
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
