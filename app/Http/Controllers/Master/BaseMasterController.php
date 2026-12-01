<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

abstract class BaseMasterController extends Controller
{
    protected string $model;
    protected string $view;
    protected string $route;
    protected array $searchable = [];
    protected array $rules = [];
    protected array $with = [];

    protected function resource(): string
    {
        return substr($this->route, strlen('master.'));
    }

    protected function pageData(): array
    {
        $resource = $this->resource();
        $definition = config("master.resources.{$resource}");

        abort_if($definition === null, 404);

        return compact('resource', 'definition');
    }

    protected function formOptions(?Model $record = null): array
    {
        $options = [];

        foreach ($this->pageData()['definition']['fields'] as $field) {
            if (!isset($field['options_source'])) {
                continue;
            }

            $sourceConfig = config("master.option_sources.{$field['options_source']}")
                ?? config("master.resources.{$field['options_source']}");
            abort_if($sourceConfig === null, 500, 'Konfigurasi sumber opsi master tidak ditemukan.');

            $source = $sourceConfig['model'];
            $label = $field['option_label'] ?? 'name';
            $query = $source::query()->orderBy($label);

            if (isset($field['options_parent_code'])) {
                $query->whereHas('header', function ($builder) use ($field): void {
                    $builder->where('kode', $field['options_parent_code']);
                });
            }

            if ($field['options_source'] === $this->resource() && isset($field['exclude_current']) && $record !== null) {
                $query->where($query->getModel()->getKeyName(), '!=', $record->getKey());
            }

            $options[$field['name']] = $query
                ->pluck($label, $field['option_value'] ?? 'id')
                ->all();
        }

        return $options;
    }

    public function index()
    {
        return view('master.index', $this->pageData());
    }

    public function create()
    {
        return view('master.form', [
            ...$this->pageData(),
            'data' => null,
            'formOptions' => $this->formOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        ($this->model)::create($validated);

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $data = $this->find($id);
        return view('master.show', [
            ...$this->pageData(),
            'data' => $data,
        ]);
    }

    public function edit(int $id)
    {
        $data = $this->find($id);
        return view('master.form', [
            ...$this->pageData(),
            'data' => $data,
            'formOptions' => $this->formOptions($data),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $this->find($id);
        $data->update($request->validate($this->rules($data)));

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->find($id)->delete();

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil dipindahkan ke sampah.');
    }

    public function restore(int $id)
    {
        $data = ($this->model)::withTrashed()->findOrFail($id);
        $data->restore();

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil dipulihkan.');
    }

    public function forceDelete(int $id)
    {
        $data = ($this->model)::withTrashed()->findOrFail($id);
        $data->forceDelete();

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil dihapus permanen.');
    }

    protected function find(int $id): Model
    {
        return ($this->model)::query()->with($this->with)->findOrFail($id);
    }

    protected function rules(?Model $record = null): array
    {
        $rules = $this->rules;

        foreach ($rules as $field => $fieldRules) {
            foreach ($fieldRules as $key => $rule) {
                if ($rule instanceof UniqueRulePlaceholder) {
                    $rules[$field][$key] = Rule::unique($rule->table, $rule->column)
                        ->ignore($record?->getKey());
                }
            }
        }

        return $rules;
    }
}

/**
 * Placeholder untuk aturan unique yang perlu mengabaikan record saat update.
 */
final class UniqueRulePlaceholder
{
    public function __construct(
        public string $table,
        public string $column
    ) {}
}
