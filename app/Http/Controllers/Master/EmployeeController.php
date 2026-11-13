<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class EmployeeController extends BaseMasterController
{
    protected string $model = Employee::class;
    protected string $view = 'master.employees';
    protected string $route = 'master.employees';
    protected array $searchable = ['employee_code', 'name', 'phone', 'position'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'employee_code' => ['required', 'string', 'max:255', Rule::unique('employees', 'employee_code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'join_date' => ['nullable', 'date'],
            'daily_rate' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
