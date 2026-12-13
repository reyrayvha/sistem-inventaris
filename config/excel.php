<?php

// Hanya mengubah folder sementara; pengaturan lain memakai bawaan maatwebsite/excel.
return [
    'temporary_files' => [
        // Tes memakai folder lain (lihat phpunit.xml), agar tidak berebut izin
        // dengan server web di Docker lokal.
        'local_path' => env('EXCEL_TEMP_PATH', storage_path('framework/cache/laravel-excel')),
        'local_permissions' => [],
        'remote_disk' => null,
        'remote_prefix' => null,
        'force_resync_remote' => null,
    ],
];
