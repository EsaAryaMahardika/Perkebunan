<?php

namespace App\Models;

use App\Models\Master\Alat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanKebunDetailAlat extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_kebun_detail_alats';
    protected $guarded = ['id'];

    public function kegiatanKebunDetail(): BelongsTo
    {
        return $this->belongsTo(KegiatanKebunDetail::class, 'kegiatan_kebun_detail_id', 'id');
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }
}
