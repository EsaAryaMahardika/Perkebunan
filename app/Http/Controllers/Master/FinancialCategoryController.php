<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\FinancialCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class FinancialCategoryController extends BaseMasterController
{
    protected string $model = FinancialCategory::class;
    protected string $view = 'master.financial-categories';
    protected string $route = 'master.financial-categories';
    protected array $searchable = ['code', 'name', 'type'];
    protected array $with = ['parent'];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('financial_categories', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:income,expense'],
            'parent_uuid' => ['nullable', 'uuid', 'exists:financial_categories,uuid'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
