<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_item', 'kategori', 'stok_saat_ini', 'minimum_stok', 'maksimum_stok', 'satuan'])]
class StokItem extends Model
{
    use HasFactory;

    public function logs(): HasMany
    {
        return $this->hasMany(StokLog::class);
    }

    public function distribusis(): HasMany
    {
        return $this->hasMany(Distribusi::class);
    }

    public function getStatusAttribute(): string
    {
        if ($this->stok_saat_ini <= 0) {
            return 'Habis';
        }
        if ($this->stok_saat_ini <= $this->minimum_stok) {
            return 'Menipis';
        }
        return 'Aman';
    }

    public function getCapacityPercentageAttribute(): int
    {
        if ($this->maksimum_stok <= 0) {
            return 0;
        }
        $percentage = ($this->stok_saat_ini / $this->maksimum_stok) * 100;
        return (int) min(100, max(0, $percentage));
    }
}
