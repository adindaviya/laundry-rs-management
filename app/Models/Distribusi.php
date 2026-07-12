<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kode', 'ruangan', 'stok_item_id', 'jumlah', 'tanggal', 'status', 'status_pengiriman'])]
class Distribusi extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(StokItem::class, 'stok_item_id');
    }
}
