<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lahan extends Model
{
    use HasUuid, SoftDeletes;
    protected $table = 'lahan';

    protected $fillable = [
        'uuid',
        'kode',
        'luas',
        'lokasi',
        'status',
        'jenis_tanah',
    ];

    protected function casts(): array
    {
        return [
            'luas' => 'decimal:2',
        ];
    }

    public function statusLahan(): BelongsTo
    {
        return $this->belongsTo(
            GeneralParameterDetail::class,
            'status'
        );
    }

    public function jenisTanah(): BelongsTo
    {
        return $this->belongsTo(
            GeneralParameterDetail::class,
            'jenis_tanah'
        );
    }
}
