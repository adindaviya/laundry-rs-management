<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laundry Rumah Sakit</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #334155;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0d9488;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0d9488;
            font-size: 22px;
            margin: 0;
        }
        .header p {
            color: #64748b;
            font-size: 10px;
            margin: 5px 0 0 0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .section-title {
            color: #0f172a;
            font-size: 14px;
            font-weight: bold;
            border-left: 3px solid #0d9488;
            padding-left: 8px;
            margin: 25px 0 15px 0;
        }
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .stats-table td {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            text-align: center;
            width: 25%;
        }
        .stats-val {
            font-size: 20px;
            font-weight: bold;
            color: #0d9488;
            margin-bottom: 5px;
        }
        .stats-lbl {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
        }
        table.data-table td {
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background-color: #dcfce7; color: #15803d; }
        .badge-warning { background-color: #fef3c7; color: #b45309; }
        .badge-info { background-color: #dbeafe; color: #1d4ed8; }
        .badge-gray { background-color: #f1f5f9; color: #475569; }
        .footer {
            margin-top: 50px;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>INOCARE LAUNDRY MANAGEMENT</h1>
        <p>Laporan Rekapitulasi Laundry & Distribusi Linen Rumah Sakit</p>
    </div>

    <table class="stats-table">
        <tr>
            <td>
                <div class="stats-val">{{ $totalBatch }}</div>
                <div class="stats-lbl">Total Batch</div>
            </td>
            <td>
                <div class="stats-val">{{ $totalLinen }}</div>
                <div class="stats-lbl">Total Linen</div>
            </td>
            <td>
                <div class="stats-val">{{ $selesaiCount }}</div>
                <div class="stats-lbl">Selesai</div>
            </td>
            <td>
                <div class="stats-val">{{ $pendingCount }}</div>
                <div class="stats-lbl">Pending</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rekapitulasi Per Ruangan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Ruangan</th>
                <th>Total Batch</th>
                <th>Total Linen</th>
                <th>Selesai</th>
                <th>Pending</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roomSummary as $room)
                <tr>
                    <td style="font-weight: bold; color: #1e293b;">{{ $room['nama'] }}</td>
                    <td>{{ $room['batch'] }}</td>
                    <td>{{ $room['linen'] }}</td>
                    <td><span class="badge badge-success">{{ $room['selesai'] }}</span></td>
                    <td><span class="badge badge-warning">{{ $room['pending'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Riwayat Aktivitas Laundry</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Kode Batch</th>
                <th>Ruangan</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $batch)
                <tr>
                    <td style="font-weight: bold; color: #0d9488;">{{ $batch->kode_batch }}</td>
                    <td>{{ $batch->asal_ruangan }}</td>
                    <td>
                        @if($batch->status === 'Selesai')
                            <span class="badge badge-success">Selesai</span>
                        @elseif($batch->status === 'Menunggu')
                            <span class="badge badge-gray">Menunggu</span>
                        @else
                            <span class="badge badge-info">{{ $batch->status }}</span>
                        @endif
                    </td>
                    <td>{{ $batch->updated_at ? $batch->updated_at->format('d-m-Y H:i') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan digenerate secara otomatis oleh sistem INOCARE pada {{ date('d-m-Y H:i') }}. &copy; 2026 Digital Hospital Laundry.
    </div>

</body>
</html>
