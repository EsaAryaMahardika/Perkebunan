<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkActivity extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'code', 'name', 'unit',
        'default_rate', 'rate_type', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'default_rate' => 'decimal:2',
        ];
    }
}