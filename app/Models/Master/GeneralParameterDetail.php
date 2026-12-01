<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralParameterDetail extends Model
{
    use HasUuid, SoftDeletes;
    protected $table = 'general_parameter_details';

    protected $fillable = [
        'uuid',
        'general_parameter_id',
        'kode',
        'deskripsi',
    ];

    public function header(): BelongsTo
    {
        return $this->belongsTo(
            GeneralParameter::class,
            'general_parameter_id'
        );
    }
}
