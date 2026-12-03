<?php

namespace App\Models;

use App\Models\Master\Bahan;
use App\Models\Master\GeneralParameterDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanKebunDetailBahan extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_kebun_detail_bahans';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['jumlah' => 'decimal:3'];
    }

    public function kegiatanKebunDetail(): BelongsTo
    {
        return $this->belongsTo(KegiatanKebunDetail::class, 'kegiatan_kebun_detail_id', 'id');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(Bahan::class, 'bahan_id');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(GeneralParameterDetail::class, 'satuan_id');
    }
}
