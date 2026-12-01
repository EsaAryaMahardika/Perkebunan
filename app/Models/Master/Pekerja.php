<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pekerja extends Model
{
    use HasUuid, SoftDeletes;
    protected $table = 'pekerja';

    protected $fillable = [
        'uuid',
        'nik',
        'nama',
        'posisi',
        'nomor_hp',
        'tanggal_bergabung',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bergabung' => 'date',
        ];
    }
}
