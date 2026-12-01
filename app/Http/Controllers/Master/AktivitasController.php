<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Aktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class AktivitasController extends BaseMasterController
{
    protected string $model = Aktivitas::class;
    protected string $view = 'master.aktifitas';
    protected string $route = 'master.aktifitas';
    protected array $searchable = ['kode', 'nama', 'rate'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'kode' => ['required', 'string', 'max:255', Rule::unique('aktivitas', 'kode')->ignore($record?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'rate' => ['required', 'string', 'max:100'],
        ];
    }
}
