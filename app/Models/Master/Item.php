<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'code', 'name', 'category',
        'unit', 'minimum_stock', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'minimum_stock' => 'decimal:2',
        ];
    }
}