<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Bahan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class BahanController extends BaseMasterController
{
    protected string $model = Bahan::class;
    protected string $view = 'master.bahan';
    protected string $route = 'master.bahan';
    protected array $searchable = ['kode', 'nama', 'stok'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'kode' => ['required', 'string', 'max:255', Rule::unique('bahan', 'kode')->ignore($record?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'decimal:0,3', 'min:0'],
        ];
    }
}
