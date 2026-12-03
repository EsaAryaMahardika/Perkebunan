<?php

namespace App\Models;

use App\Models\Master\Pekerja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KegiatanKebunDetail extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_kebun_details';
    protected $guarded = ['id'];

    public function detailAlat(): HasMany
    {
        return $this->hasMany(KegiatanKebunDetailAlat::class, 'kegiatan_kebun_detail_id', 'id');
    }

    public function detailBahan(): HasMany
    {
        return $this->hasMany(KegiatanKebunDetailBahan::class, 'kegiatan_kebun_detail_id', 'id');
    }

    public function kegiatanKebun(): BelongsTo
    {
        return $this->belongsTo(KegiatanKebun::class, 'kegiatan_kebun_id', 'id');
    }

    public function pekerja(): BelongsTo
    {
        return $this->belongsTo(Pekerja::class, 'pekerja_id');
    }
}
