<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Land;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class LandController extends BaseMasterController
{
    protected string $model = Land::class;
    protected string $view = 'master.lands';
    protected string $route = 'master.lands';
    protected array $searchable = ['code', 'name', 'location', 'status'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('lands', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'area_ha' => ['nullable', 'numeric', 'min:0'],
            'location' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'topography' => ['nullable', 'string', 'max:255'],
            'soil_type' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
