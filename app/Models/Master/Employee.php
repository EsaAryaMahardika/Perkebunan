<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'employee_code', 'name', 'position',
        'phone', 'address', 'join_date', 'daily_rate',
        'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => 'date',
            'daily_rate' => 'decimal:2',
        ];
    }
}