<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Alat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class AlatController extends BaseMasterController
{
    protected string $model = Alat::class;
    protected string $view = 'master.alat';
    protected string $route = 'master.alat';
    protected array $searchable = ['kode', 'nama', 'nopol'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'kode' => ['required', 'string', 'max:255', Rule::unique('alat', 'kode')->ignore($record?->id)],
            'nama' => ['required', 'string', 'max:30', Rule::unique('alat', 'nopol')->ignore($record?->id)],
            'nopol' => ['nullable', 'string', 'max:255'],
        ];
    }
}
