@extends('adminlte::page')

@section('title', 'Detail ' . $definition['title'] . ' | Arsy')

@section('content_header')
    <h1>Detail {{ $definition['title'] }}</h1>
@stop

@section('content')
    <div class="container-fluid">
        <x-adminlte-card :title="$definition['title']" theme="primary" :icon="$definition['icon']">
            <dl class="row mb-0">
                @foreach ($definition['fields'] as $field)
                    @php
                        $value = data_get($data, $field['column'] ?? $field['name']);
                        if ($value instanceof \DateTimeInterface) {
                            $value = $value->format('d-m-Y');
                        }
                        if ($value !== null && isset($field['options'][$value])) {
                            $value = $field['options'][$value];
                        }
                    @endphp
                    <dt class="col-sm-3">{{ $field['label'] }}</dt>
                    <dd class="col-sm-9">{{ $value === null || $value === '' ? '-' : $value }}</dd>
                @endforeach
            </dl>
            <x-slot name="footerSlot">
                <a href="{{ route("master.{$resource}.index") }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route("master.{$resource}.edit", $data) }}" class="btn btn-warning">
                    <i class="fas fa-pencil-alt mr-1"></i> Ubah
                </a>
            </x-slot>
        </x-adminlte-card>
    </div>
@stop
