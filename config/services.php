<?php

return [
    'nextcloud' => [
        'url' => env('NEXTCLOUD_URL', 'http://localhost:8080'),
        'materi_url' => env('NEXTCLOUD_MATERI_URL', 'http://localhost:8080/apps/files'),
        'tugas_url' => env('NEXTCLOUD_TUGAS_URL', 'http://localhost:8080/apps/files'),
    ],
];
