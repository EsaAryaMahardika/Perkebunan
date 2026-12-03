<?php

namespace App\Models;

use App\Models\Master\Aktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KegiatanKebun extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_kebun';
    protected $guarded = [];

    public function aktivitas(): BelongsTo
    {
        return $this->belongsTo(Aktivitas::class, 'aktifitas_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(KegiatanKebunDetail::class, 'kegiatan_kebun_id', 'id');
    }
}
