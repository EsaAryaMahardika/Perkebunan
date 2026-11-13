<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\WorkActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class WorkActivityController extends BaseMasterController
{
    protected string $model = WorkActivity::class;
    protected string $view = 'master.work-activities';
    protected string $route = 'master.work-activities';
    protected array $searchable = ['code', 'name', 'unit'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('work_activities', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:100'],
            'default_rate' => ['nullable', 'numeric', 'min:0'],
            'rate_type' => ['required', 'in:unit,daily,fixed'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
