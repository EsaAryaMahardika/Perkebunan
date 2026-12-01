<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bahan extends Model
{
    use HasUuid, SoftDeletes;
    protected $table = 'bahan';

    protected $fillable = [
        'uuid',
        'kode',
        'nama',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'decimal:3',
        ];
    }
}
