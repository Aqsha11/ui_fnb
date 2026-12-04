<?php

/*
|--------------------------------------------------------------------------
| Aplikasi Pabalu yang login lewat SSO pabalu.id
|--------------------------------------------------------------------------
| Outlet dengan jenis yang punya 'app' di config/outlets.php dibuka di aplikasi ini.
| - url        : alamat aplikasi (produksi: https://fnb.pabalu.id)
| - entry_path : rute di aplikasi tsb. yang memulai login SSO (Socialite driver "pabalu")
| Host dari setiap url juga diizinkan sebagai tujuan redirect setelah logout SSO.
*/

return [
    'apps' => [
        'fnb' => [
            'name' => 'Pabalu F&B',
            'url' => rtrim((string) env('PABALU_FNB_URL', 'https://fnb.pabalu.id'), '/'),
            'entry_path' => '/auth/sso/redirect',
        ],
    ],
];
