<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Lahan;
use App\Models\Master\GeneralParameter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class LahanController extends BaseMasterController
{
    protected string $model = Lahan::class;
    protected string $view = 'master.lahan';
    protected string $route = 'master.lahan';
    protected array $searchable = ['kode', 'luas', 'lokasi', 'status', 'jenis_tanah'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'kode' => ['required', 'string', 'max:255', Rule::unique('lahan', 'kode')->ignore($record?->id)],
            'luas' => ['required', 'decimal:0,2'],
            'lokasi' => ['nullable', 'string'],
            'status' => [
                'required',
                'integer',
                Rule::exists('general_parameter_details', 'id')->where(
                    'general_parameter_id',
                    GeneralParameter::query()->where('kode', 'STATUS')->value('id')
                ),
            ],
            'jenis_tanah' => [
                'required',
                'integer',
                Rule::exists('general_parameter_details', 'id')->where(
                    'general_parameter_id',
                    GeneralParameter::query()->where('kode', 'TANAH')->value('id')
                ),
            ],
        ];
    }
}
