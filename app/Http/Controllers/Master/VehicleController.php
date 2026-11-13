<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class VehicleController extends BaseMasterController
{
    protected string $model = Vehicle::class;
    protected string $view = 'master.vehicles';
    protected string $route = 'master.vehicles';
    protected array $searchable = ['code', 'plate_number', 'type', 'brand', 'model'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('vehicles', 'code')->ignore($record?->id)],
            'plate_number' => ['nullable', 'string', 'max:30', Rule::unique('vehicles', 'plate_number')->ignore($record?->id)],
            'type' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'numeric', 'min:0'],
            'capacity_unit' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
