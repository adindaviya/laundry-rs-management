@extends('layouts.app')

@section('header_title', 'Laundry Management Center')
@section('header_subtitle', 'Operasional Linen Rumah Sakit')

@section('content')
<div class="space-y-8 animate-fade-in" data-aos="fade-up">

    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Order Hari Ini -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Order Hari Ini</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $totalOrderHariIni }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fas fa-tshirt"></i>
            </div>
        </div>

        <!-- Diproses -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Diproses</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $totalDiproses }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fas fa-soap"></i>
            </div>
        </div>

        <!-- Distribusi -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">Distribusi</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $totalDistribusi }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-truck"></i>
            </div>
        </div>

        <!-- SLA -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block">SLA</span>
                <span class="text-3xl font-extrabold text-slate-800 block">{{ $slaRate }}%</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <!-- Warnings / Maintenance alerts -->
    <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm space-y-2">
        <div class="flex items-center gap-3 text-sm font-semibold text-rose-600">
            <i class="fas fa-exclamation-triangle"></i>
            <span>8 order melebihi SLA distribusi</span>
        </div>
        <div class="flex items-center gap-3 text-sm font-semibold text-amber-600">
            <i class="fas fa-cog"></i>
            <span>Setrika Roll sedang maintenance</span>
        </div>
    </div>

    <!-- Mid Section: Chart and Statuses -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monitoring Produksi (Chart.js) -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm lg:col-span-2">
            <h3 class="text-base font-bold text-slate-800 mb-6">Monitoring Produksi</h3>
            <div class="h-64 relative">
                <canvas id="productionChart"></canvas>
            </div>
        </div>

        <!-- Status Mesin & Indikator Operasional -->
        <div class="space-y-6 lg:col-span-1">
            <!-- Card: Status Mesin -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-800">Status Mesin</h3>
                <div class="divide-y divide-slate-50">
                    @foreach($mesins as $mesin)
                        <div class="flex items-center justify-between py-2 text-xs">
                            <span class="font-medium text-slate-600">{{ $mesin->nama_mesin }}</span>
                            @if($mesin->status === 'Aktif')
                                <span class="inline-flex px-2 py-0.5 rounded bg-emerald-50 text-emerald-600 font-semibold">Aktif</span>
                            @elseif($mesin->status === 'Maintenance')
                                <span class="inline-flex px-2 py-0.5 rounded bg-amber-50 text-amber-600 font-semibold">Maintenance</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded bg-rose-50 text-rose-600 font-semibold font-semibold">Rusak</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Card: Indikator Operasional -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-800">Indikator Operasional</h3>
                <div class="space-y-3.5">
                    <!-- SLA -->
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>SLA</span>
                            <span>96%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 96%"></div>
                        </div>
                    </div>
                    <!-- Utilisasi -->
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>Utilisasi</span>
                            <span>78%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="bg-blue-500 h-1.5 rounded-full" style="width: 78%"></div>
                        </div>
                    </div>
                    <!-- Downtime -->
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>Downtime</span>
                            <span>4%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="bg-rose-500 h-1.5 rounded-full" style="width: 4%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Order Laundry Terbaru -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="text-base font-bold text-slate-800">Order Laundry Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-4 px-6">Order</th>
                        <th class="py-4 px-6">Ruangan</th>
                        <th class="py-4 px-6">Linen</th>
                        <th class="py-4 px-6">Berat</th>
                        <th class="py-4 px-6">Priority</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">SLA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($latestOrders as $ord)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-teal-600">{{ $ord->kode_order }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $ord->ruangan }}</td>
                            <td class="py-4 px-6 text-slate-500">{{ $ord->linen_type }}</td>
                            <td class="py-4 px-6 text-slate-800 font-medium">{{ $ord->berat }} Kg</td>
                            <td class="py-4 px-6">
                                @if($ord->priority === 'High')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-600">High</span>
                                @elseif($ord->priority === 'Medium')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-amber-400/10 text-amber-500">Medium</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500">Normal</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($ord->status === 'Diproses')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">Diproses</span>
                                @elseif($ord->status === 'Distribusi')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-600">Distribusi</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">Selesai</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-500 font-medium">
                                @if($ord->status === 'Selesai')
                                    Sesuai
                                @else
                                    {{ $ord->sla_limit_hours }} Jam
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <i class="fas fa-history text-3xl mb-3 block"></i>
                                Tidak ada data order terbaru
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Load Chart.js CDN for reliable rendering inside Blade template -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('productionChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($productionData['hours']) !!},
                datasets: [
                    {
                        label: 'Masuk (Linen)',
                        data: {!! json_encode($productionData['in']) !!},
                        backgroundColor: '#0d9488', // Teal 600
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.5,
                    },
                    {
                        label: 'Keluar (Linen)',
                        data: {!! json_encode($productionData['out']) !!},
                        backgroundColor: '#2dd4bf', // Teal 400
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                family: 'Poppins',
                                size: 11
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Poppins',
                                size: 10
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            font: {
                                family: 'Poppins',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
