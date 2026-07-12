<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['stok_item_id', 'user_id', 'petugas_nama', 'aktivitas', 'jumlah'])]
class StokLog extends Model
{
    use HasFactory;

    public function item(): BelongsTo
    {
        return $this->belongsTo(StokItem::class, 'stok_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
