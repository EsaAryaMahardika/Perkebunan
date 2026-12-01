<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeneralParameter extends Model
{
    use HasUuid, SoftDeletes;
    protected $table = 'general_parameters';

    protected $fillable = [
        'uuid',
        'kode',
        'deskripsi',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(
            GeneralParameterDetail::class,
            'general_parameter_id'
        );
    }
}
