<?php

namespace App\Exports;

use App\Models\Batch;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Batch::with('mesin')->latest()->get();
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Laporan Aktivitas Laundry';
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Kode Batch',
            'Asal Ruangan',
            'Jumlah Linen',
            'Status',
            'Progress (%)',
            'Nama Mesin',
            'Durasi (Menit)',
            'Mulai Pada',
            'Selesai Pada',
        ];
    }

    /**
     * @param mixed $batch
     * @return array
     */
    public function map($batch): array
    {
        return [
            $batch->id,
            $batch->kode_batch,
            $batch->asal_ruangan,
            $batch->jumlah_linen . ' Item',
            $batch->status,
            $batch->progress . '%',
            $batch->mesin ? $batch->mesin->nama_mesin : '-',
            $batch->duration_minutes ? $batch->duration_minutes . ' menit' : '-',
            $batch->started_at ? $batch->started_at->format('Y-m-d H:i:s') : '-',
            $batch->finished_at ? $batch->finished_at->format('Y-m-d H:i:s') : '-',
        ];
    }
}
