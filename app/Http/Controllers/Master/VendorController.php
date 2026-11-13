<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\Vendor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class VendorController extends BaseMasterController
{
    protected string $model = Vendor::class;
    protected string $view = 'master.vendors';
    protected string $route = 'master.vendors';
    protected array $searchable = ['code', 'name', 'phone', 'email', 'vendor_type'];
    protected array $with = [];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'code' => ['required', 'string', 'max:255', Rule::unique('vendors', 'code')->ignore($record?->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'vendor_type' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
