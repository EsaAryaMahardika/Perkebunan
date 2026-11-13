<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Land extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'code', 'name', 'area_ha', 'location',
        'status', 'topography', 'soil_type', 'notes',
    ];

    public function plantingCycles()
    {
        return $this->hasMany(PlantingCycle::class);
    }
}