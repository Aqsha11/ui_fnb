<?php

/*
|--------------------------------------------------------------------------
| Jenis outlet / usaha
|--------------------------------------------------------------------------
| Dipakai oleh form register dan form tambah outlet di dashboard.
| - features : modul yang otomatis aktif untuk jenis ini
| - capacity : satu isian kapasitas khusus per jenis (opsional, boleh null)
| - app      : (opsional) kunci di config/pabalu-apps.php; outlet jenis ini dibuka di aplikasi tsb.
*/

return [
    'types' => [
        'warung-makan' => [
            'label' => 'Warung Makan',
            'app' => 'fnb',
            'icon' => 'i-utensils',
            'desc' => 'Kasir cepat, mode dapur, dan pengaturan meja.',
            'features' => ['Kasir Cepat', 'Mode Dapur', 'Sistem Shift', 'Stok Otomatis'],
            'capacity' => ['label' => 'Jumlah meja', 'suffix' => 'meja', 'placeholder' => '12', 'max' => 500],
        ],
        'kafe-coffee-shop' => [
            'label' => 'Kafe & Coffee Shop',
            'app' => 'fnb',
            'icon' => 'i-coffee',
            'desc' => 'Pesanan minuman, mode dapur/bar, dan etalase menu.',
            'features' => ['Kasir Cepat', 'Mode Dapur', 'Sistem Shift', 'Etalase Publik'],
            'capacity' => ['label' => 'Jumlah meja', 'suffix' => 'meja', 'placeholder' => '10', 'max' => 500],
        ],
        'retail-toko' => [
            'label' => 'Retail / Toko',
            'icon' => 'i-store',
            'desc' => 'Kasir barang dengan stok dan HPP otomatis.',
            'features' => ['Kasir Cepat', 'Stok Otomatis', 'Sistem Shift', 'Katalog Produk'],
            'capacity' => ['label' => 'Jumlah mesin kasir', 'suffix' => 'kasir', 'placeholder' => '2', 'max' => 100],
        ],
        'salon' => [
            'label' => 'Salon',
            'icon' => 'i-scissors',
            'desc' => 'Kasir layanan dengan pelacakan bahan pemakaian.',
            'features' => ['Kasir Layanan', 'Pelacakan Bahan', 'Sistem Shift'],
            'capacity' => ['label' => 'Jumlah kursi layanan', 'suffix' => 'kursi', 'placeholder' => '4', 'max' => 200],
        ],
        'laundry' => [
            'label' => 'Laundry',
            'icon' => 'i-washing',
            'desc' => 'Alur cucian masuk, diproses, selesai, diambil.',
            'features' => ['Kasir Layanan', 'Status Cucian', 'Pelacakan Bahan'],
            'capacity' => ['label' => 'Kapasitas per hari', 'suffix' => 'kg', 'placeholder' => '50', 'max' => 10000],
        ],
        'sewa-rental' => [
            'label' => 'Sewa / Rental',
            'icon' => 'i-car',
            'desc' => 'Booking unit, durasi sewa, dan deposit.',
            'features' => ['Booking & Deposit', 'Kasir Cepat', 'Laporan Penjualan'],
            'capacity' => ['label' => 'Jumlah unit disewakan', 'suffix' => 'unit', 'placeholder' => '8', 'max' => 1000],
        ],
        'lainnya' => [
            'label' => 'Lainnya',
            'icon' => 'i-sparkles',
            'desc' => 'Usaha lain dengan fitur kasir dan laporan dasar.',
            'features' => ['Kasir Cepat', 'Stok Otomatis', 'Laporan Penjualan'],
            'capacity' => null,
        ],
    ],
];
