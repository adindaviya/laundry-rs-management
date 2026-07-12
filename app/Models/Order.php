<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['kode_order', 'ruangan', 'linen_type', 'berat', 'priority', 'status', 'sla_limit_hours'])]
class Order extends Model
{
    use HasFactory;
}
