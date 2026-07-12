<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kode_batch', 'asal_ruangan', 'jumlah_linen', 'status', 'progress', 'started_at', 'finished_at', 'duration_minutes', 'mesin_id'])]
class Batch extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function mesin(): BelongsTo
    {
        return $this->belongsTo(Mesin::class);
    }
}
