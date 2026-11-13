<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\PlantingCycle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PlantingCycleController extends BaseMasterController
{
    protected string $model = PlantingCycle::class;
    protected string $view = 'master.planting-cycles';
    protected string $route = 'master.planting-cycles';
    protected array $searchable = ['code', 'variety', 'status'];
    protected array $with = ['land'];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'land_id' => ['required', 'integer', 'exists:lands,id'],
            'code' => ['required', 'string', 'max:255', Rule::unique('planting_cycles', 'code')->ignore($record?->id)],
            'variety' => ['nullable', 'string', 'max:255'],
            'planting_date' => ['nullable', 'date'],
            'estimated_harvest_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'actual_harvest_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'status' => ['required', 'in:planned,planted,harvested,cancelled'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
