<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'nama_mesin', 'jenis', 'kapasitas', 'lokasi', 'status'])]
class Mesin extends Model
{
    use HasFactory;

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }
}
