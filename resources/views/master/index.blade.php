@extends('adminlte::page')

@section('title', $definition['title_plural'] . ' | Arsy')

@section('content_header')
    <h1>{{ $definition['title_plural'] }}</h1>
@stop

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <x-adminlte-card :title="$definition['title_plural']" theme="primary" :icon="$definition['icon']">
            @livewire('master.master-table', ['resource' => $resource])
        </x-adminlte-card>
    </div>
@stop

@section('css')
    @livewireStyles
@stop

@section('js')
    @livewireScripts
@stop
