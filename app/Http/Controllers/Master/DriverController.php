<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Driver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class DriverController extends BaseMasterController
{
    protected string $model = Driver::class;
    protected string $view = 'master.drivers';
    protected string $route = 'master.drivers';
    protected array $searchable = ['code', 'name', 'phone', 'license_number'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('drivers', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
