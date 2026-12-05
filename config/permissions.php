<?php

/*
|--------------------------------------------------------------------------
| Katalog hak akses per jenis outlet
|--------------------------------------------------------------------------
| Super admin mengatur hak akses setiap role untuk tiap jenis outlet (config/outlets.php).
| - types : '*' = berlaku untuk semua jenis outlet, atau daftar kunci jenis outlet.
| Hak akses dikirim ke aplikasi Pabalu lain lewat SSO (GET /api/user, outlets[].permissions).
*/

return [
    'groups' => [
        'kasir' => 'Kasir',
        'katalog' => 'Produk & stok',
        'operasional' => 'Operasional',
        'laporan' => 'Laporan',
        'pengaturan' => 'Pengaturan',
    ],

    'permissions' => [
        'kasir.transaksi' => ['label' => 'Melayani transaksi kasir', 'group' => 'kasir', 'types' => '*'],
        'kasir.diskon' => ['label' => 'Memberi diskon & membatalkan transaksi', 'group' => 'kasir', 'types' => '*'],
        'shift.kelola' => ['label' => 'Buka/tutup shift & setor kas', 'group' => 'kasir', 'types' => '*'],

        'produk.kelola' => ['label' => 'Kelola produk, menu & harga', 'group' => 'katalog', 'types' => '*'],
        'stok.kelola' => ['label' => 'Kelola stok & bahan baku', 'group' => 'katalog', 'types' => ['warung-makan', 'kafe-coffee-shop', 'retail-toko', 'salon', 'laundry', 'lainnya']],

        'dapur.pesanan' => ['label' => 'Mode dapur / bar (proses pesanan)', 'group' => 'operasional', 'types' => ['warung-makan', 'kafe-coffee-shop']],
        'meja.kelola' => ['label' => 'Kelola meja & pesanan meja', 'group' => 'operasional', 'types' => ['warung-makan', 'kafe-coffee-shop']],
        'layanan.bahan' => ['label' => 'Catat pemakaian bahan layanan', 'group' => 'operasional', 'types' => ['salon', 'laundry']],
        'cucian.status' => ['label' => 'Ubah status cucian', 'group' => 'operasional', 'types' => ['laundry']],
        'booking.kelola' => ['label' => 'Kelola booking, unit & deposit', 'group' => 'operasional', 'types' => ['sewa-rental']],

        'laporan.lihat' => ['label' => 'Lihat laporan penjualan', 'group' => 'laporan', 'types' => '*'],
        'laporan.keuangan' => ['label' => 'Lihat laporan keuangan & laba', 'group' => 'laporan', 'types' => '*'],

        'karyawan.kelola' => ['label' => 'Kelola karyawan', 'group' => 'pengaturan', 'types' => '*'],
        'outlet.pengaturan' => ['label' => 'Ubah pengaturan outlet', 'group' => 'pengaturan', 'types' => '*'],
    ],

    /*
    | Role bawaan (dibuat oleh migrasi). Role "owner" adalah role sistem: selalu memiliki semua hak akses
    | dan menjadi role bawaan akun baru. Nilai permissions di sini hanya isian awal; ubah lewat panel admin.
    */
    'default_roles' => [
        'owner' => ['name' => 'Owner', 'description' => 'Pemilik usaha. Selalu memiliki semua hak akses.', 'system' => true, 'permissions' => []],
        'manajer' => ['name' => 'Manajer', 'description' => 'Mengelola operasional outlet sehari-hari.', 'system' => false, 'permissions' => [
            'kasir.transaksi', 'kasir.diskon', 'shift.kelola', 'produk.kelola', 'stok.kelola', 'dapur.pesanan', 'meja.kelola',
            'layanan.bahan', 'cucian.status', 'booking.kelola', 'laporan.lihat',
        ]],
        'kasir' => ['name' => 'Kasir', 'description' => 'Melayani transaksi di kasir.', 'system' => false, 'permissions' => [
            'kasir.transaksi', 'shift.kelola', 'meja.kelola', 'cucian.status', 'booking.kelola',
        ]],
        'dapur' => ['name' => 'Dapur / Bar', 'description' => 'Memproses pesanan di dapur atau bar.', 'system' => false, 'permissions' => [
            'dapur.pesanan', 'layanan.bahan',
        ]],
    ],
];
