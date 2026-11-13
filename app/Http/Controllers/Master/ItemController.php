<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Item;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ItemController extends BaseMasterController
{
    protected string $model = Item::class;
    protected string $view = 'master.items';
    protected string $route = 'master.items';
    protected array $searchable = ['code', 'name', 'category'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('items', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'minimum_stock' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
