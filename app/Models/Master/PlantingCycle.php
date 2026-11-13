<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlantingCycle extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'land_id', 'code', 'variety',
        'planting_date', 'estimated_harvest_date',
        'actual_harvest_date', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'estimated_harvest_date' => 'date',
            'actual_harvest_date' => 'date',
        ];
    }

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}