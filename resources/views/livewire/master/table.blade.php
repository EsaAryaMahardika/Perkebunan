<div>
    <div class="row mb-3">
        <div class="col-md-5 mb-2">
            <input
                type="search"
                class="form-control"
                placeholder="Cari {{ strtolower($definition['title']) }}..."
                wire:model.live.debounce.300ms="search"
                aria-label="Cari data"
            >
        </div>
        <div class="col-md-7 d-flex flex-wrap justify-content-md-end align-items-center">
            <div class="custom-control custom-checkbox mr-3 mb-2">
                <input type="checkbox" class="custom-control-input" id="with-trashed-{{ $resource }}" wire:model.live="withTrashed">
                <label class="custom-control-label" for="with-trashed-{{ $resource }}">Termasuk sampah</label>
            </div>
            <div class="custom-control custom-checkbox mr-3 mb-2">
                <input type="checkbox" class="custom-control-input" id="only-trashed-{{ $resource }}" wire:model.live="onlyTrashed">
                <label class="custom-control-label" for="only-trashed-{{ $resource }}">Hanya sampah</label>
            </div>
            <select class="form-control form-control-sm mr-2 mb-2" style="width: auto" wire:model.live="perPage" aria-label="Jumlah data per halaman">
                <option value="15">15 per halaman</option>
                <option value="30">30 per halaman</option>
                <option value="50">50 per halaman</option>
            </select>
            <a href="{{ route("master.{$resource}.create") }}" class="btn btn-primary mb-2">
                <i class="fas fa-plus mr-1"></i> Tambah {{ $definition['title'] }}
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th style="width: 55px">No.</th>
                    @foreach ($fields as $field)
                        <th>{{ $field['label'] }}</th>
                    @endforeach
                    <th style="min-width: 190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $index => $record)
                    <tr wire:key="record-{{ $record->getKey() }}">
                        <td>{{ $data->firstItem() + $index }}</td>
                        @foreach ($fields as $field)
                            @php
                                $value = data_get($record, $field['column'] ?? $field['name']);
                                if ($value !== null && isset($field['options'][$value])) {
                                    $value = $field['options'][$value];
                                }
                            @endphp
                            <td>{{ $value === null || $value === '' ? '-' : $value }}</td>
                        @endforeach
                        <td class="text-nowrap">
                            @if (!$record->trashed())
                                <a href="{{ route("master.{$resource}.show", $record) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route("master.{$resource}.edit", $record) }}" class="btn btn-sm btn-warning" title="Ubah">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <form action="{{ route("master.{$resource}.destroy", $record) }}" method="POST" class="d-inline" onsubmit="return confirm('Pindahkan data ini ke sampah?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route("master.{$resource}.restore", $record->getKey()) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </form>
                                <form action="{{ route("master.{$resource}.force-delete", $record->getKey()) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini secara permanen? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus permanen">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($fields) + 2 }}" class="text-center text-muted py-4">
                            Data {{ strtolower($definition['title']) }} tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <small class="text-muted mb-2">
            Menampilkan {{ $data->firstItem() ?? 0 }}-{{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} data
        </small>
        {{ $data->links() }}
    </div>
</div>
