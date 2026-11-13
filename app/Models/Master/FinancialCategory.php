<?php

namespace App\Models\Master;

use App\Models\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialCategory extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'code', 'name', 'type',
        'parent_uuid', 'notes',
    ];

    public function parent()
    {
        return $this->belongsTo(
            self::class,
            'parent_uuid',
            'uuid'
        );
    }

    public function children()
    {
        return $this->hasMany(
            self::class,
            'parent_uuid',
            'uuid'
        );
    }
}