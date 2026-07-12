<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['code', 'nama_linen', 'kategori', 'stok', 'status'])]
class Linen extends Model
{
    use HasFactory;
}
