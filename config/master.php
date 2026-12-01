<?php

use App\Models\Master\Aktivitas;
use App\Models\Master\Alat;
use App\Models\Master\Bahan;
use App\Models\Master\GeneralParameterDetail;
use App\Models\Master\Lahan;
use App\Models\Master\Pekerja;
use App\Models\Master\GeneralParameter;

return [
    'option_sources' => [
        'general-parameter-details' => [
            'model' => GeneralParameterDetail::class,
            'label' => 'deskripsi',
        ],
    ],
    'resources' => [
        'pekerja' => [
            'model' => Pekerja::class,
            'title' => 'Pekerja',
            'title_plural' => 'Data Pekerja',
            'icon' => 'fas fa-users',
            'searchable' => ['nik', 'nama', 'nomor_hp', 'posisi', 'tanggal_bergabung'],
            'with' => [],
            'fields' => [
                ['name' => 'nik', 'label' => 'NIK', 'required' => true, 'list' => true],
                ['name' => 'nama', 'label' => 'Nama', 'required' => true, 'list' => true],
                ['name' => 'posisi', 'label' => 'Posisi', 'required' => true, 'list' => true],
                ['name' => 'nomor_hp', 'label' => 'Nomor HP'],
                ['name' => 'tanggal_bergabung', 'label' => 'Tanggal Bergabung', 'type' => 'date', 'list' => true],
            ],
        ],
        'lahan' => [
            'model' => Lahan::class,
            'title' => 'Lahan',
            'title_plural' => 'Data Lahan',
            'icon' => 'fas fa-map-marked-alt',
            'searchable' => ['kode', 'luas', 'lokasi', 'status', 'jenis_tanah'],
            'with' => ['statusLahan', 'jenisTanah'],
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'required' => true, 'list' => true],
                ['name' => 'luas', 'label' => 'Luas', 'type' => 'number', 'step' => '0.01', 'required' => true, 'list' => true],
                ['name' => 'lokasi', 'label' => 'Lokasi', 'type' => 'textarea', 'list' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options_source' => 'general-parameter-details', 'option_label' => 'deskripsi', 'options_parent_code' => 'STATUS', 'column' => 'statusLahan.deskripsi', 'list' => true],
                ['name' => 'jenis_tanah', 'label' => 'Jenis Tanah', 'type' => 'select', 'required' => true, 'options_source' => 'general-parameter-details', 'option_label' => 'deskripsi', 'options_parent_code' => 'TANAH', 'column' => 'jenisTanah.deskripsi', 'list' => true],
            ],
        ],
        'bahan' => [
            'model' => Bahan::class,
            'title' => 'Bahan',
            'title_plural' => 'Data Bahan',
            'icon' => 'fas fa-boxes',
            'searchable' => ['kode', 'nama', 'stok'],
            'with' => [],
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'required' => true, 'list' => true],
                ['name' => 'nama', 'label' => 'Nama', 'required' => true, 'list' => true],
                ['name' => 'stok', 'label' => 'Stok', 'type' => 'number', 'step' => '0.001', 'required' => true, 'list' => true],
            ],
        ],
        'alat' => [
            'model' => Alat::class,
            'title' => 'Alat',
            'title_plural' => 'Data Alat',
            'icon' => 'fas fa-tools',
            'searchable' => ['kode', 'nama', 'nopol'],
            'with' => [],
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'required' => true, 'list' => true],
                ['name' => 'nama', 'label' => 'Nama', 'required' => true, 'list' => true],
                ['name' => 'nopol', 'label' => 'Nomor Polisi', 'list' => true],
            ],
        ],
        'aktifitas' => [
            'model' => Aktivitas::class,
            'title' => 'Aktivitas',
            'title_plural' => 'Data Aktivitas',
            'icon' => 'fas fa-tasks',
            'searchable' => ['kode', 'nama', 'rate'],
            'with' => [],
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'required' => true, 'list' => true],
                ['name' => 'nama', 'label' => 'Nama', 'required' => true, 'list' => true],
                ['name' => 'rate', 'label' => 'Tarif', 'required' => true, 'list' => true],
            ],
        ],
        'general-parameters' => [
            'model' => GeneralParameter::class,
            'title' => 'Parameter Umum',
            'title_plural' => 'Data Parameter Umum',
            'icon' => 'fas fa-sliders-h',
            'searchable' => ['kode', 'deskripsi'],
            'with' => ['details'],
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'required' => true, 'list' => true],
                ['name' => 'deskripsi', 'label' => 'Deskripsi', 'required' => true, 'list' => true],
            ],
        ],
    ],
];
