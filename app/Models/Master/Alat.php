<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alat extends Model
{
    use HasUuid, SoftDeletes;    

    protected $table = 'alat';

    protected $fillable = [
        'uuid',
        'kode',
        'nama',
        'nopol',
    ];
}
