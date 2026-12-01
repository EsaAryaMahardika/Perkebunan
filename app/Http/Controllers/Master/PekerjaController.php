<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Pekerja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PekerjaController extends BaseMasterController
{
    protected string $model = Pekerja::class;
    protected string $view = 'master.pekerja';
    protected string $route = 'master.pekerja';
    protected array $searchable = ['nik', 'nama', 'nomor_hp', 'posisi', 'tanggal_bergabung'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'nik' => ['required', 'string', 'max:255', Rule::unique('pekerja', 'nik')->ignore($record?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'posisi' => ['required'],
            'nomor_hp' => ['nullable', 'string', 'max:30'],
            'tanggal_bergabung' => ['nullable', 'date'],
        ];
    }
}
