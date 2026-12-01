@extends('adminlte::page')

@php
    $editing = $data !== null;
    $pageTitle = ($editing ? 'Ubah ' : 'Tambah ') . $definition['title'];
@endphp

@section('title', $pageTitle . ' | Arsy')

@section('content_header')
    <h1>{{ $pageTitle }}</h1>
@stop

@section('content')
    <div class="container-fluid">
        <x-adminlte-card :title="$pageTitle" theme="primary" :icon="$definition['icon']">
            <form action="{{ $editing ? route("master.{$resource}.update", $data) : route("master.{$resource}.store") }}" method="POST">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="row">
                    @foreach ($definition['fields'] as $field)
                        @php
                            $name = $field['name'];
                            $value = old($name, $data?->getAttribute($name));
                            if ($value instanceof \DateTimeInterface) {
                                $value = $value->format('Y-m-d');
                            }
                            $type = $field['type'] ?? 'text';
                            $width = $type === 'textarea' ? 'col-12' : 'col-md-6';
                        @endphp
                        <div class="{{ $width }}">
                            <div class="form-group">
                                <label for="{{ $name }}">{{ $field['label'] }} @if ($field['required'] ?? false)<span class="text-danger">*</span>@endif</label>
                                @if ($type === 'textarea')
                                    <textarea
                                        name="{{ $name }}"
                                        id="{{ $name }}"
                                        class="form-control @error($name) is-invalid @enderror"
                                        rows="3"
                                        @required($field['required'] ?? false)
                                    >{{ $value }}</textarea>
                                @elseif ($type === 'select')
                                    <select
                                        name="{{ $name }}"
                                        id="{{ $name }}"
                                        class="form-control @error($name) is-invalid @enderror"
                                        @required($field['required'] ?? false)
                                    >
                                        <option value="">-- Pilih {{ strtolower($field['label']) }} --</option>
                                        @foreach (($field['options'] ?? $formOptions[$name] ?? []) as $optionValue => $optionLabel)
                                            <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>
                                                {{ $optionLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input
                                        type="{{ $type }}"
                                        name="{{ $name }}"
                                        id="{{ $name }}"
                                        value="{{ $value }}"
                                        class="form-control @error($name) is-invalid @enderror"
                                        @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                                        @if ($type === 'number') min="0" @endif
                                        @required($field['required'] ?? false)
                                    >
                                @endif
                                @error($name)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($resource === 'general-parameters')
                    @php
                        $detailRows = old('details');
                        if ($detailRows === null) {
                            $detailRows = $data
                                ? $data->details->map(fn ($detail) => [
                                    'id' => $detail->id,
                                    'kode' => $detail->kode,
                                    'deskripsi' => $detail->deskripsi,
                                ])->all()
                                : [];
                        }
                        if ($detailRows === []) {
                            $detailRows = [['kode' => '', 'deskripsi' => '']];
                        }
                    @endphp

                    <div class="form-group mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0">Detail Parameter</h5>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="add-general-parameter-detail">
                                <i class="fas fa-plus mr-1"></i> Tambah Baris
                            </button>
                        </div>

                        @error('details')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="table-responsive">
                            <table class="table table-bordered" id="general-parameter-details">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 30%">Kode Detail</th>
                                        <th>Deskripsi Detail</th>
                                        <th style="width: 90px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detailRows as $index => $detail)
                                        <tr>
                                            <td>
                                                <input
                                                    type="hidden"
                                                    name="details[{{ $index }}][id]"
                                                    value="{{ $detail['id'] ?? '' }}"
                                                    data-detail-field="id"
                                                >
                                                <input
                                                    type="text"
                                                    name="details[{{ $index }}][kode]"
                                                    value="{{ $detail['kode'] ?? '' }}"
                                                    class="form-control @error("details.{$index}.kode") is-invalid @enderror"
                                                    maxlength="255"
                                                    required
                                                    data-detail-field="kode"
                                                >
                                                @error("details.{$index}.kode")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td>
                                                <input
                                                    type="text"
                                                    name="details[{{ $index }}][deskripsi]"
                                                    value="{{ $detail['deskripsi'] ?? '' }}"
                                                    class="form-control @error("details.{$index}.deskripsi") is-invalid @enderror"
                                                    maxlength="255"
                                                    required
                                                    data-detail-field="deskripsi"
                                                >
                                                @error("details.{$index}.deskripsi")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger remove-general-parameter-detail" title="Hapus baris">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <template id="general-parameter-detail-template">
                        <tr>
                            <td>
                                <input type="hidden" data-detail-field="id">
                                <input type="text" class="form-control" maxlength="255" required data-detail-field="kode">
                            </td>
                            <td>
                                <input type="text" class="form-control" maxlength="255" required data-detail-field="deskripsi">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger remove-general-parameter-detail" title="Hapus baris">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                @endif

                <div class="d-flex justify-content-end">
                    <a href="{{ route("master.{$resource}.index") }}" class="btn btn-secondary mr-2">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </x-adminlte-card>
    </div>
@stop

@if ($resource === 'general-parameters')
    @section('js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tableBody = document.querySelector('#general-parameter-details tbody');
                const template = document.querySelector('#general-parameter-detail-template');
                const addButton = document.querySelector('#add-general-parameter-detail');

                const updateFieldNames = function () {
                    tableBody.querySelectorAll('tr').forEach(function (row, index) {
                        row.querySelectorAll('[data-detail-field]').forEach(function (field) {
                            field.name = `details[${index}][${field.dataset.detailField}]`;
                        });
                    });
                };

                addButton.addEventListener('click', function () {
                    tableBody.appendChild(template.content.cloneNode(true));
                    updateFieldNames();
                });

                tableBody.addEventListener('click', function (event) {
                    const removeButton = event.target.closest('.remove-general-parameter-detail');
                    if (!removeButton || tableBody.querySelectorAll('tr').length <= 1) {
                        return;
                    }

                    removeButton.closest('tr').remove();
                    updateFieldNames();
                });

                updateFieldNames();
            });
        </script>
    @endsection
@endif
