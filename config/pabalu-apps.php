<?php

/*
|--------------------------------------------------------------------------
| Aplikasi Pabalu yang login lewat SSO pabalu.id
|--------------------------------------------------------------------------
| Outlet dengan jenis yang punya 'app' di config/outlets.php dibuka di aplikasi ini.
| - category   : nama kelompok jenis outlet di halaman "Tambah outlet" (mis. F&B)
| - url        : alamat aplikasi (produksi: https://fnb.pabalu.id)
| - entry_path : rute di aplikasi tsb. yang memulai login SSO (Socialite driver "pabalu");
|                menerima ?outlet=<id> dan ?next=<path> (tujuan setelah masuk)
| - quota_path : endpoint aplikasi tsb. untuk cek kuota outlet paket (panggilan server, Bearer sync_secret)
| - plans_path : endpoint aplikasi tsb. untuk daftar paket & harga di halaman publik (panggilan server, Bearer sync_secret)
| - push_path  : endpoint aplikasi tsb. yang menerima outlet baru dari pabalu.id (panggilan server, Bearer sync_secret)
| - sync_secret: kunci acak yang sama dengan PABALU_SSO_SYNC_SECRET di aplikasi tsb. Kosong = kuota tidak dicek & outlet baru dikirim saat dibuka
| - admin_path : halaman role & hak akses di panel super admin aplikasi tsb.
|                Super admin pabalu.id diarahkan ke sana; status super admin ikut lewat SSO.
| Host dari setiap url juga diizinkan sebagai tujuan redirect setelah logout SSO.
|
| Menambah aplikasi baru (mis. retail.pabalu.id): tambahkan entri di sini, lalu isi 'app' => 'retail'
| pada jenis outlet terkait di config/outlets.php.
*/

return [
    /*
    | Domain bersama untuk cookie penanda sesi (mis. .pabalu.id), agar aplikasi di subdomain ikut keluar /
    | berganti akun saat akun di pabalu.id berganti. Kosong = nonaktif (mis. lokal: beda host).
    | Lihat App\Http\Middleware\ShareSsoSession.
    */
    'session_cookie_domain' => env('PABALU_SSO_COOKIE_DOMAIN'),

    'apps' => [
        'fnb' => [
            'name' => 'Pabalu F&B',
            'category' => 'F&B (Makanan & Minuman)',
            'tagline' => 'Warung makan, kafe, coffee shop, dan usaha kuliner lain. Dikelola di fnb.pabalu.id.',
            'url' => rtrim((string) env('PABALU_FNB_URL', 'https://fnb.pabalu.id'), '/'),
            'entry_path' => '/auth/sso/redirect',
            'quota_path' => '/api/pabalu/outlet-quota',
            'plans_path' => '/api/pabalu/plans',
            'push_path' => '/api/pabalu/outlets',
            'sync_secret' => env('PABALU_FNB_SYNC_SECRET'),
            'admin_path' => '/admin/roles',
        ],
    ],
];
