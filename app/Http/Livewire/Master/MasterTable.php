<?php

namespace App\Http\Livewire\Master;

use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class MasterTable extends Component
{
    use WithPagination;

    #[Locked]
    public string $resource;

    #[Url(as: 'search', history: true)]
    public string $search = '';

    #[Url(as: 'with_trashed')]
    public bool $withTrashed = false;

    #[Url(as: 'only_trashed')]
    public bool $onlyTrashed = false;

    public int $perPage = 15;

    protected string $paginationTheme = 'bootstrap';

    public function mount(string $resource): void
    {
        abort_if(!config("master.resources.{$resource}"), 404);

        $this->resource = $resource;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedWithTrashed(): void
    {
        if ($this->withTrashed) {
            $this->onlyTrashed = false;
        }

        $this->resetPage();
    }

    public function updatedOnlyTrashed(): void
    {
        if ($this->onlyTrashed) {
            $this->withTrashed = false;
        }

        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        if (!in_array($this->perPage, [15, 30, 50], true)) {
            $this->perPage = 15;
        }

        $this->resetPage();
    }

    public function render()
    {
        $definition = config("master.resources.{$this->resource}");
        $model = $definition['model'];
        $query = $model::query()->with($definition['with'] ?? []);

        if ($this->onlyTrashed) {
            $query->onlyTrashed();
        } elseif ($this->withTrashed) {
            $query->withTrashed();
        }

        $search = trim($this->search);
        if ($search !== '') {
            $query->where(function ($builder) use ($definition, $search) {
                foreach ($definition['searchable'] as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        return view('livewire.master.table', [
            'definition' => $definition,
            'fields' => array_values(array_filter(
                $definition['fields'],
                fn (array $field): bool => $field['list'] ?? false
            )),
            'data' => $query->latest('id')->paginate($this->perPage),
        ]);
    }
}
