<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aktivitas extends Model
{
    use HasUuid, SoftDeletes;

    protected $table = 'aktivitas';

    protected $fillable = [
        'uuid',
        'kode',
        'nama',
        'rate',
    ];
}