<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class WarehouseController extends BaseMasterController
{
    protected string $model = Warehouse::class;
    protected string $view = 'master.warehouses';
    protected string $route = 'master.warehouses';
    protected array $searchable = ['code', 'name', 'location', 'status'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('warehouses', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
