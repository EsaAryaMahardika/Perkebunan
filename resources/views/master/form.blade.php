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
