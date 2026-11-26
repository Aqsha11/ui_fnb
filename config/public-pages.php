<?php

return [
    'whatsapp' => 'https://wa.me/6281234567890',

    'menus' => [
        'produk' => [
            'label' => 'Produk',
            'icon' => 'i-layers',
            'columns' => [
                ['title' => 'Solusi Utama', 'items' => [
                    ['label' => 'Pabalu POS', 'desc' => 'Kasir cepat untuk setiap outlet', 'href' => '/produk/pabalu-pos', 'icon' => 'i-cash'],
                    ['label' => 'Etalase Digital', 'desc' => 'Tampil di marketplace Pabalu', 'href' => '/produk/etalase-digital', 'icon' => 'i-store'],
                    ['label' => 'Multi-Outlet', 'desc' => 'Satu akun kelola banyak cabang', 'href' => '/produk/multi-outlet', 'icon' => 'i-layers'],
                ]],
                ['title' => 'Dukung Operasional', 'items' => [
                    ['label' => 'Mode Dapur', 'desc' => 'Order masuk, proses, checkout', 'href' => '/produk/mode-dapur', 'icon' => 'i-utensils'],
                    ['label' => 'Manajemen Stok', 'desc' => 'Stok & HPP tercatat otomatis', 'href' => '/produk/manajemen-stok', 'icon' => 'i-box'],
                    ['label' => 'Laporan Penjualan', 'desc' => 'Keputusan berdasarkan data', 'href' => '/produk/laporan-penjualan', 'icon' => 'i-chart'],
                ]],
            ],
            'highlight' => ['title' => 'Mulai tanpa biaya', 'desc' => 'Paket Free untuk 1 outlet.', 'href' => '/harga', 'cta' => 'Lihat harga'],
            'footer' => ['label' => 'Lihat semua produk', 'href' => '/produk'],
        ],

        'fitur' => [
            'label' => 'Fitur',
            'icon' => 'i-sparkles',
            'columns' => [
                ['title' => 'Kasir & Transaksi', 'items' => [
                    ['label' => 'Kasir Cepat', 'desc' => 'Transaksi harian lebih rapi', 'href' => '/fitur/kasir-cepat', 'icon' => 'i-cash'],
                    ['label' => 'Mode Dapur', 'desc' => 'Alur order dapur yang jelas', 'href' => '/fitur/mode-dapur', 'icon' => 'i-utensils'],
                    ['label' => 'Sistem Shift', 'desc' => 'Kontrol kas harian per shift', 'href' => '/fitur/sistem-shift', 'icon' => 'i-clock'],
                    ['label' => 'Booking & Deposit', 'desc' => 'Khusus usaha sewa/rental', 'href' => '/fitur/booking-deposit', 'icon' => 'i-car'],
                ]],
                ['title' => 'Manajemen Bisnis', 'items' => [
                    ['label' => 'Multi-Outlet', 'desc' => 'Kasir per outlet, satu akun', 'href' => '/fitur/multi-outlet', 'icon' => 'i-layers'],
                    ['label' => 'Stok Otomatis', 'desc' => 'Persediaan selalu terkini', 'href' => '/fitur/stok-otomatis', 'icon' => 'i-box'],
                    ['label' => 'Pelacakan Bahan', 'desc' => 'Hitung HPP layanan dengan mudah', 'href' => '/fitur/pelacakan-bahan', 'icon' => 'i-box'],
                    ['label' => 'Laporan Lanjutan', 'desc' => 'Analisis untuk paket Pro', 'href' => '/fitur/laporan-lanjutan', 'icon' => 'i-chart'],
                ]],
                ['title' => 'Pertumbuhan', 'items' => [
                    ['label' => 'Etalase Publik', 'desc' => 'Produk dilihat calon pelanggan', 'href' => '/fitur/etalase-publik', 'icon' => 'i-store'],
                    ['label' => 'Katalog Produk', 'desc' => 'Makanan, minuman, jasa & sewa', 'href' => '/fitur/katalog-produk', 'icon' => 'i-box'],
                    ['label' => 'Laporan Penjualan', 'desc' => 'Pantau performa bisnis', 'href' => '/fitur/laporan-penjualan', 'icon' => 'i-chart'],
                ]],
            ],
            'highlight' => ['title' => 'Fitur sesuai jenis usaha', 'desc' => 'Dari warung sampai rental.', 'href' => '/solusi', 'cta' => 'Lihat solusi'],
            'footer' => ['label' => 'Lihat semua fitur', 'href' => '/fitur'],
        ],

        'solusi' => [
            'label' => 'Solusi',
            'icon' => 'i-store',
            'columns' => [
                ['title' => 'Makanan & Minuman', 'items' => [
                    ['label' => 'Warung Makan', 'desc' => 'Kasir cepat & mode dapur', 'href' => '/solusi/warung-makan', 'icon' => 'i-utensils'],
                    ['label' => 'Kafe & Coffee Shop', 'desc' => 'Transaksi dan etalase minuman', 'href' => '/solusi/kafe-coffee-shop', 'icon' => 'i-coffee'],
                ]],
                ['title' => 'Ritel & Jasa', 'items' => [
                    ['label' => 'Retail / Toko', 'desc' => 'Kasir dengan stok otomatis', 'href' => '/solusi/retail-toko', 'icon' => 'i-store'],
                    ['label' => 'Salon', 'desc' => 'Kasir layanan + pelacakan bahan', 'href' => '/solusi/salon', 'icon' => 'i-scissors'],
                    ['label' => 'Laundry', 'desc' => 'Masuk, proses, selesai, diambil', 'href' => '/solusi/laundry', 'icon' => 'i-washing'],
                ]],
                ['title' => 'Aset & Sewa', 'items' => [
                    ['label' => 'Sewa / Rental', 'desc' => 'Booking unit, durasi, deposit', 'href' => '/solusi/sewa-rental', 'icon' => 'i-car'],
                    ['label' => 'Multi-Outlet', 'desc' => 'Satu owner, banyak cabang', 'href' => '/solusi/multi-outlet', 'icon' => 'i-layers'],
                ]],
            ],
            'highlight' => ['title' => 'Usaha Anda belum ada?', 'desc' => 'Diskusikan kebutuhan Anda bersama kami.', 'href' => 'https://wa.me/6281234567890', 'cta' => 'Chat kami'],
            'footer' => ['label' => 'Lihat semua solusi', 'href' => '/solusi'],
        ],

        'resources' => [
            'label' => 'Resources',
            'icon' => 'i-shield',
            'align' => 'right',
            'columns' => [
                ['title' => 'Panduan', 'items' => [
                    ['label' => 'Tentang Pabalu', 'desc' => 'Kenapa kami dibangun untuk UMKM', 'href' => '/resources/tentang-pabalu', 'icon' => 'i-users'],
                    ['label' => 'Pusat Bantuan', 'desc' => 'Jawaban untuk pertanyaan umum', 'href' => '/resources/pusat-bantuan', 'icon' => 'i-chat'],
                    ['label' => 'Kebijakan Privasi', 'desc' => 'Data Anda tetap aman', 'href' => '/resources/kebijakan-privasi', 'icon' => 'i-shield'],
                ]],
                ['title' => 'Etalase Pabalu', 'items' => [
                    ['label' => 'Makanan', 'desc' => 'Menu siap saji favorit', 'href' => '/resources/makanan', 'icon' => 'i-utensils'],
                    ['label' => 'Sembako', 'desc' => 'Kebutuhan harian', 'href' => '/resources/sembako', 'icon' => 'i-box'],
                    ['label' => 'Minuman', 'desc' => 'Coffee, non coffee & dessert', 'href' => '/resources/minuman', 'icon' => 'i-coffee'],
                    ['label' => 'Jasa Sewa', 'desc' => 'Sewa kendaraan & peralatan', 'href' => '/resources/jasa-sewa', 'icon' => 'i-car'],
                ]],
                ['title' => 'Bantuan', 'items' => [
                    ['label' => 'Hubungi Kami', 'desc' => 'Chat tim Pabalu via WhatsApp', 'href' => '/resources/hubungi-kami', 'icon' => 'i-phone'],
                    ['label' => 'Paket & Harga', 'desc' => 'Free dan Pro untuk bisnis Anda', 'href' => '/resources/paket-harga', 'icon' => 'i-receipt'],
                ]],
            ],
            'highlight' => ['title' => 'Butuh pendampingan?', 'desc' => 'Kami siap bantu migrasi dan implementasi.', 'href' => 'https://wa.me/6281234567890', 'cta' => 'Diskusi kebutuhan'],
            'footer' => ['label' => 'Lihat semua resources', 'href' => '/resources'],
        ],
    ],

    'pages' => [
        'produk' => [
            'eyebrow' => 'Produk Pabalu',
            'title' => 'Semua Kebutuhan Bisnis, dalam Satu Platform',
            'lead' => 'Pabalu menggabungkan kasir, pengelolaan outlet, dan etalase digital dalam satu sistem. Catat transaksi dengan rapi, pantau stok, dan biarkan pelanggan menemukan produk Anda.',
            'stats' => [
                ['value' => '6', 'label' => 'jenis usaha didukung'],
                ['value' => '1', 'label' => 'akun untuk banyak outlet di Pro'],
                ['value' => '2', 'label' => 'paket: Free & Pro'],
            ],
            'sections' => [
                ['title' => 'Inti bisnis Anda', 'text' => 'Tiga produk utama yang bekerja bersama sejak hari pertama Anda mendaftar.', 'cards' => [
                    ['icon' => 'i-cash', 'title' => 'Pabalu POS', 'text' => 'Kasir cepat untuk transaksi harian di setiap outlet.', 'href' => '/produk/pabalu-pos'],
                    ['icon' => 'i-store', 'title' => 'Etalase Digital', 'text' => 'Tampilkan produk Anda kepada calon pelanggan.', 'href' => '/produk/etalase-digital'],
                    ['icon' => 'i-layers', 'title' => 'Multi-Outlet', 'text' => 'Satu akun owner, banyak cabang tetap terpantau.', 'href' => '/produk/multi-outlet'],
                ]],
                ['title' => 'Dukungan operasional', 'text' => 'Detail kecil yang membuat bisnis sehari-hari terasa lebih mudah.', 'cards' => [
                    ['icon' => 'i-utensils', 'title' => 'Mode Dapur', 'text' => 'Alur order masuk, diproses, lalu checkout.', 'href' => '/produk/mode-dapur'],
                    ['icon' => 'i-box', 'title' => 'Manajemen Stok', 'text' => 'Persediaan dan HPP berkurang otomatis.', 'href' => '/produk/manajemen-stok'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Penjualan', 'text' => 'Data penjualan siap jadi bahan keputusan.', 'href' => '/produk/laporan-penjualan'],
                ]],
            ],
        ],

        'fitur' => [
            'eyebrow' => 'Fitur Pabalu',
            'title' => 'Fitur yang Bekerja Bersama, Bukan Sekadar Menu',
            'lead' => 'Dari transaksi di kasir sampai produk yang dilihat pelanggan, setiap fitur Pabalu saling terhubung. Pilih yang Anda butuhkan hari ini, sisanya bisa ditambahkan saat bisnis berkembang.',
            'stats' => [
                ['value' => '11', 'label' => 'fitur utama'],
                ['value' => '3', 'label' => 'kelompok kebutuhan'],
                ['value' => '1', 'label' => 'akun terintegrasi'],
            ],
            'sections' => [
                ['title' => 'Kasir & transaksi', 'text' => 'Melancarkan aktivitas paling sibuk di bisnis Anda.', 'cards' => [
                    ['icon' => 'i-cash', 'title' => 'Kasir Cepat', 'text' => 'Transaksi harian tercatat dalam beberapa ketukan.', 'href' => '/fitur/kasir-cepat'],
                    ['icon' => 'i-utensils', 'title' => 'Mode Dapur', 'text' => 'Order masuk, diproses, dan checkout jelas alurnya.', 'href' => '/fitur/mode-dapur'],
                    ['icon' => 'i-clock', 'title' => 'Sistem Shift', 'text' => 'Kontrol kas harian per petugas dan per shift.', 'href' => '/fitur/sistem-shift'],
                    ['icon' => 'i-car', 'title' => 'Booking & Deposit', 'text' => 'Khusus usaha sewa dengan durasi dan deposit.', 'href' => '/fitur/booking-deposit'],
                ]],
                ['title' => 'Manajemen bisnis', 'text' => 'Rapikan operasional tanpa menambah pekerjaan administratif.', 'cards' => [
                    ['icon' => 'i-layers', 'title' => 'Multi-Outlet', 'text' => 'Kasir per outlet, rekap di satu akun owner.', 'href' => '/fitur/multi-outlet'],
                    ['icon' => 'i-box', 'title' => 'Stok Otomatis', 'text' => 'Persediaan berkurang setiap ada penjualan.', 'href' => '/fitur/stok-otomatis'],
                    ['icon' => 'i-box', 'title' => 'Pelacakan Bahan', 'text' => 'Hitung HPP layanan dengan lebih mudah.', 'href' => '/fitur/pelacakan-bahan'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Lanjutan', 'text' => 'Analisis mendalam untuk paket Pro.', 'href' => '/fitur/laporan-lanjutan'],
                ]],
                ['title' => 'Pertumbuhan usaha', 'text' => 'Bantu bisnis Anda dikenal lebih banyak orang.', 'cards' => [
                    ['icon' => 'i-store', 'title' => 'Etalase Publik', 'text' => 'Halaman produk yang bisa dilihat siapa saja.', 'href' => '/fitur/etalase-publik'],
                    ['icon' => 'i-box', 'title' => 'Katalog Produk', 'text' => 'Makanan, minuman, jasa, sampai sewa.', 'href' => '/fitur/katalog-produk'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Penjualan', 'text' => 'Pantau performa dan tren penjualan.', 'href' => '/fitur/laporan-penjualan'],
                ]],
            ],
        ],

        'solusi' => [
            'eyebrow' => 'Solusi Pabalu',
            'title' => 'Satu Sistem, Berbagai Alur Usaha',
            'lead' => 'Setiap jenis usaha punya cara kerja berbeda. Pabalu menyesuaikan fiturnya mulai dari warung makan, kafe, retail, salon, laundry, hingga rental.',
            'stats' => [
                ['value' => '6', 'label' => 'jenis usaha'],
                ['value' => '1', 'label' => 'alur kasir konsisten'],
                ['value' => '100%', 'label' => 'tercatat digital'],
            ],
            'sections' => [
                ['title' => 'Makanan & minuman', 'text' => 'Untuk bisnis yang melayani banyak order dalam waktu singkat.', 'cards' => [
                    ['icon' => 'i-utensils', 'title' => 'Warung Makan', 'text' => 'Kasir cepat dengan alur dapur yang jelas.', 'href' => '/solusi/warung-makan'],
                    ['icon' => 'i-coffee', 'title' => 'Kafe & Coffee Shop', 'text' => 'Transaksi minuman sekaligus etalase digital.', 'href' => '/solusi/kafe-coffee-shop'],
                ]],
                ['title' => 'Ritel & jasa', 'text' => 'Untuk usaha dengan stok atau layanan yang perlu dipantau.', 'cards' => [
                    ['icon' => 'i-store', 'title' => 'Retail / Toko', 'text' => 'Kasir dengan pencatatan stok otomatis.', 'href' => '/solusi/retail-toko'],
                    ['icon' => 'i-scissors', 'title' => 'Salon', 'text' => 'Kasir layanan dan pelacakan bahan/HPP.', 'href' => '/solusi/salon'],
                    ['icon' => 'i-washing', 'title' => 'Laundry', 'text' => 'Alur masuk, proses, selesai, sampai dibayar.', 'href' => '/solusi/laundry'],
                ]],
                ['title' => 'Aset & sewa', 'text' => 'Untuk bisnis dengan unit, durasi, dan deposit.', 'cards' => [
                    ['icon' => 'i-car', 'title' => 'Sewa / Rental', 'text' => 'Booking unit, durasi sewa, dan deposit.', 'href' => '/solusi/sewa-rental'],
                    ['icon' => 'i-layers', 'title' => 'Multi-Outlet', 'text' => 'Satu owner mengelola banyak cabang.', 'href' => '/solusi/multi-outlet'],
                ]],
            ],
        ],

        'harga' => [
            'eyebrow' => 'Paket & Harga',
            'title' => 'Register, Naik Kelas Saat Bisnis Berkembang',
            'lead' => 'Coba Pabalu tanpa biaya untuk satu outlet. Saat usaha Anda punya lebih banyak cabang atau butuh analisis lanjutan, beralih ke paket Pro dengan harga yang dibahas sesuai kebutuhan.',
            'stats' => [
                ['value' => 'Rp0', 'label' => 'untuk paket Free'],
                ['value' => '1', 'label' => 'outlet di paket Free'],
                ['value' => 'Pro', 'label' => 'fleksibel sesuai kebutuhan'],
            ],
            'sections' => [
                ['title' => 'Pilih paket', 'text' => 'Dua pilihan yang bisa mengikuti pertumbuhan usaha Anda.', 'cards' => [
                    ['icon' => 'i-check-circle', 'title' => 'Free — Gratis', 'text' => 'Cocok untuk satu outlet yang baru merapikan transaksi.', 'href' => '/resources/paket-harga'],
                    ['icon' => 'i-sparkles', 'title' => 'Pro — Sesuai Kebutuhan', 'text' => 'Multi-outlet, laporan lanjutan, dan fitur sesuai jenis usaha.', 'href' => '/resources/paket-harga'],
                ]],
                ['title' => 'Fitur yang ikut berkembang', 'text' => 'Fungsi inti tetap ada, fitur lanjutan tersedia saat Anda siap.', 'cards' => [
                    ['icon' => 'i-cash', 'title' => 'Kasir & Shift', 'text' => 'Transaksi dan kontrol kas harian.', 'href' => '/fitur/kasir-cepat'],
                    ['icon' => 'i-chart', 'title' => 'Laporan Penjualan', 'text' => 'Dari rekap harian sampai analisis lanjutan.', 'href' => '/fitur/laporan-penjualan'],
                    ['icon' => 'i-layers', 'title' => 'Multi-Outlet', 'text' => 'Satu akun untuk banyak lokasi.', 'href' => '/fitur/multi-outlet'],
                ]],
            ],
        ],

        'resources' => [
            'eyebrow' => 'Resources',
            'title' => 'Panduan, Bantuan, dan Etalase Pabalu',
            'lead' => 'Kenali Pabalu lebih dekat, cari jawaban atas pertanyaan umum, dan jelajahi kategori yang tersedia di etalase digital kami.',
            'stats' => [
                ['value' => '9', 'label' => 'halaman panduan'],
                ['value' => '4', 'label' => 'kategori etalase'],
                ['value' => '1', 'label' => 'tim siap membantu'],
            ],
            'sections' => [
                ['title' => 'Panduan', 'text' => 'Informasi dasar sebelum Anda mulai menggunakan Pabalu.', 'cards' => [
                    ['icon' => 'i-users', 'title' => 'Tentang Pabalu', 'text' => 'Kenapa platform ini dibangun untuk UMKM.', 'href' => '/resources/tentang-pabalu'],
                    ['icon' => 'i-chat', 'title' => 'Pusat Bantuan', 'text' => 'Jawaban untuk pertanyaan yang paling sering muncul.', 'href' => '/resources/pusat-bantuan'],
                    ['icon' => 'i-shield', 'title' => 'Kebijakan Privasi', 'text' => 'Bagaimana data bisnis Anda dijaga.', 'href' => '/resources/kebijakan-privasi'],
                ]],
                ['title' => 'Etalase Pabalu', 'text' => 'Contoh kategori produk yang bisa tampil di etalase digital.', 'cards' => [
                    ['icon' => 'i-utensils', 'title' => 'Makanan', 'text' => 'Menu siap saji favorit pelanggan.', 'href' => '/resources/makanan'],
                    ['icon' => 'i-box', 'title' => 'Sembako', 'text' => 'Kebutuhan harian yang sering dibeli.', 'href' => '/resources/sembako'],
                    ['icon' => 'i-coffee', 'title' => 'Minuman', 'text' => 'Coffee, non coffee, dan dessert.', 'href' => '/resources/minuman'],
                    ['icon' => 'i-car', 'title' => 'Jasa Sewa', 'text' => 'Kendaraan dan peralatan yang bisa disewa.', 'href' => '/resources/jasa-sewa'],
                ]],
                ['title' => 'Butuh bantuan langsung?', 'text' => 'Tim Pabalu siap mendampingi lewat WhatsApp.', 'cards' => [
                    ['icon' => 'i-phone', 'title' => 'Hubungi Kami', 'text' => 'Chat tim Pabalu untuk konsultasi.', 'href' => '/resources/hubungi-kami'],
                    ['icon' => 'i-receipt', 'title' => 'Paket & Harga', 'text' => 'Bandingkan paket Free dan Pro.', 'href' => '/resources/paket-harga'],
                ]],
            ],
        ],
    ],

    'details' => [
        'produk' => [
            'pabalu-pos' => [
                'title' => 'Pabalu POS',
                'lead' => 'Kasir yang dirancang untuk transaksi harian UMKM. Setiap penjualan langsung tercatat, stok berkurang otomatis, dan laporannya siap dipantau.',
                'icon' => 'i-cash',
                'points' => ['Transaksi cepat dengan beberapa ketukan', 'Stok dan laporan ikut ter-update', 'Bisa dipakai di setiap outlet'],
            ],
            'etalase-digital' => [
                'title' => 'Etalase Digital',
                'lead' => 'Tampilkan produk usaha Anda dalam halaman etalase publik agar calon pelanggan bisa melihat menu, harga, dan kategori yang tersedia.',
                'icon' => 'i-store',
                'points' => ['Halaman produk yang mudah dibagikan', 'Kategori makanan, minuman, dan jasa', 'Satu akun untuk kelola etalase'],
            ],
            'multi-outlet' => [
                'title' => 'Multi-Outlet',
                'lead' => 'Satu akun owner untuk mengelola banyak cabang. Setiap outlet punya kasir sendiri, sementara rekapnya tetap terkumpul.',
                'icon' => 'i-layers',
                'points' => ['Kasir per outlet tetap mandiri', 'Rekap penjualan terpusat', 'Cocok saat bisnis mulai berkembang'],
            ],
            'mode-dapur' => [
                'title' => 'Mode Dapur',
                'lead' => 'Alur order yang jelas untuk warung makan dan kafe: order masuk, diproses di dapur, lalu checkout setelah siap disajikan.',
                'icon' => 'i-utensils',
                'points' => ['Status order terlihat jelas', 'Antrean dapur lebih tertata', 'Minim salah saji saat ramai'],
            ],
            'manajemen-stok' => [
                'title' => 'Manajemen Stok',
                'lead' => 'Pantau persediaan barang dan bahan tanpa pencatatan manual. Setiap transaksi otomatis mengurangi stok yang sesuai.',
                'icon' => 'i-box',
                'points' => ['Stok berkurang otomatis', 'HPP lebih mudah dihitung', 'Persediaan selalu terkini'],
            ],
            'laporan-penjualan' => [
                'title' => 'Laporan Penjualan',
                'lead' => 'Lihat penjualan harian, performa outlet, dan tren transaksi dalam satu tempat agar keputusan bisnis berdasarkan data.',
                'icon' => 'i-chart',
                'points' => ['Rekap harian dan per outlet', 'Tren penjualan mudah dibaca', 'Siap untuk paket Pro'],
            ],
        ],

        'fitur' => [
            'kasir-cepat' => [
                'title' => 'Kasir Cepat',
                'lead' => 'Proses transaksi harian dengan langkah singkat. Cocok untuk warung, kafe, toko, salon, laundry, dan rental.',
                'icon' => 'i-cash',
                'points' => ['Transaksi tercatat otomatis', 'Harga dan jumlah jelas', 'Struk transaksi rapi'],
            ],
            'mode-dapur' => [
                'title' => 'Mode Dapur',
                'lead' => 'Pisahkan alur kasir dan dapur agar order tidak tertukar saat jam ramai. Status setiap pesanan bisa dipantau.',
                'icon' => 'i-utensils',
                'points' => ['Order masuk tercatat', 'Status diproses terlihat', 'Checkout setelah siap'],
            ],
            'sistem-shift' => [
                'title' => 'Sistem Shift',
                'lead' => 'Kontrol kas harian per petugas dan per shift sehingga selisih kas lebih mudah dicek di akhir hari.',
                'icon' => 'i-clock',
                'points' => ['Kas per shift tercatat', 'Petugas lebih bertanggung jawab', 'Selisih mudah dilacak'],
            ],
            'booking-deposit' => [
                'title' => 'Booking & Deposit',
                'lead' => 'Khusus usaha sewa dan rental: catat unit yang disewa, durasi sewa, serta deposit yang dibayarkan pelanggan.',
                'icon' => 'i-car',
                'points' => ['Booking unit jelas', 'Durasi sewa tercatat', 'Deposit ikut terpantau'],
            ],
            'multi-outlet' => [
                'title' => 'Multi-Outlet',
                'lead' => 'Kasir berjalan mandiri di tiap outlet, sementara owner melihat rekap keseluruhan dari satu akun.',
                'icon' => 'i-layers',
                'points' => ['Akses per outlet', 'Rekap pusat real-time', 'Cocok untuk ekspansi'],
            ],
            'stok-otomatis' => [
                'title' => 'Stok Otomatis',
                'lead' => 'Setiap penjualan langsung mengurangi persediaan, jadi Anda tidak perlu mencatat stok manual berulang kali.',
                'icon' => 'i-box',
                'points' => ['Pengurangan stok otomatis', 'Data selalu terkini', 'Lebih sedikit kerja administratif'],
            ],
            'pelacakan-bahan' => [
                'title' => 'Pelacakan Bahan',
                'lead' => 'Pantau bahan yang dipakai untuk setiap layanan agar perhitungan HPP salon, kafe, atau laundry lebih akurat.',
                'icon' => 'i-box',
                'points' => ['Bahan tercatat per layanan', 'HPP lebih mudah dihitung', 'Margin usaha lebih jelas'],
            ],
            'laporan-lanjutan' => [
                'title' => 'Laporan Lanjutan',
                'lead' => 'Analisis yang lebih dalam tersedia di paket Pro: performa outlet, tren transaksi, dan laporan sesuai jenis usaha.',
                'icon' => 'i-chart',
                'points' => ['Analisis per outlet', 'Tren penjualan', 'Laporan sesuai usaha'],
            ],
            'etalase-publik' => [
                'title' => 'Etalase Publik',
                'lead' => 'Halaman etalase yang bisa dilihat calon pelanggan. Produk Anda tampil rapi dengan kategori dan harga yang jelas.',
                'icon' => 'i-store',
                'points' => ['Etalase bisa dibagikan', 'Produk tampil rapi', 'Menambah jangkauan pelanggan'],
            ],
            'katalog-produk' => [
                'title' => 'Katalog Produk',
                'lead' => 'Susun katalog untuk makanan, minuman, sembako, jasa, hingga sewa dengan kategori yang mudah dipahami pelanggan.',
                'icon' => 'i-box',
                'points' => ['Kategori fleksibel', 'Harga tampil jelas', 'Satu katalog untuk semua produk'],
            ],
            'laporan-penjualan' => [
                'title' => 'Laporan Penjualan',
                'lead' => 'Pantau omzet, jumlah transaksi, dan performa outlet dari satu dashboard yang mudah dibaca.',
                'icon' => 'i-chart',
                'points' => ['Omzet harian terlihat', 'Transaksi terhitung otomatis', 'Performa outlet terpantau'],
            ],
        ],

        'solusi' => [
            'warung-makan' => [
                'title' => 'Warung Makan',
                'lead' => 'Kasir cepat dan mode dapur membantu warung makan melayani banyak order tanpa kehilangan catatan transaksi.',
                'icon' => 'i-utensils',
                'points' => ['Order masuk langsung tercatat', 'Antrean dapur lebih jelas', 'Penjualan harian ter-rekap'],
            ],
            'kafe-coffee-shop' => [
                'title' => 'Kafe & Coffee Shop',
                'lead' => 'Catat transaksi minuman dan makanan ringan, lalu tampilkan menu andalan di etalase digital Pabalu.',
                'icon' => 'i-coffee',
                'points' => ['Kasir minuman yang cepat', 'Menu tampil di etalase', 'Stok bahan terpantau'],
            ],
            'retail-toko' => [
                'title' => 'Retail / Toko',
                'lead' => 'Setiap penjualan mengurangi stok otomatis sehingga persediaan toko selalu sesuai dengan data di sistem.',
                'icon' => 'i-store',
                'points' => ['Kasir dengan stok otomatis', 'Persediaan selalu akurat', 'Laporan penjualan tersedia'],
            ],
            'salon' => [
                'title' => 'Salon',
                'lead' => 'Catat layanan yang diberikan, pantau pemakaian bahan, dan hitung HPP dengan lebih mudah.',
                'icon' => 'i-scissors',
                'points' => ['Kasir layanan salon', 'Pelacakan bahan', 'Perhitungan HPP lebih mudah'],
            ],
            'laundry' => [
                'title' => 'Laundry',
                'lead' => 'Alur cucian mengikuti tahapan jelas: masuk, diproses, selesai, lalu diambil dan dibayar pelanggan.',
                'icon' => 'i-washing',
                'points' => ['Status cucian terpantau', 'Alur kerja lebih rapi', 'Pembayaran tercatat'],
            ],
            'sewa-rental' => [
                'title' => 'Sewa / Rental',
                'lead' => 'Kelola booking unit, durasi sewa, dan deposit dalam satu sistem yang mudah dipahami tim lapangan.',
                'icon' => 'i-car',
                'points' => ['Booking unit jelas', 'Durasi sewa tercatat', 'Deposit tidak terlewat'],
            ],
            'multi-outlet' => [
                'title' => 'Multi-Outlet',
                'lead' => 'Untuk pemilik usaha dengan banyak cabang: kasir tiap outlet berjalan mandiri dan owner melihat rekapnya.',
                'icon' => 'i-layers',
                'points' => ['Kasir per cabang', 'Rekap terpusat', 'Skalakan usaha lebih mudah'],
            ],
        ],

        'resources' => [
            'tentang-pabalu' => [
                'title' => 'Tentang Pabalu',
                'lead' => 'Pabalu adalah platform kasir sekaligus marketplace yang dibangun untuk membantu UMKM mengelola bisnis lebih mudah dan rapi.',
                'icon' => 'i-users',
                'points' => ['Dari transaksi harian sampai etalase digital', 'Dirancang untuk enam jenis usaha', 'Waktunya UMKM Naik Kelas'],
            ],
            'pusat-bantuan' => [
                'title' => 'Pusat Bantuan',
                'lead' => 'Temukan jawaban atas pertanyaan seputar pendaftaran, kasir, outlet, stok, etalase, dan paket Pabalu.',
                'icon' => 'i-chat',
                'points' => ['Panduan mulai pakai Pabalu', 'Bantuan transaksi dan stok', 'Cara naik ke paket Pro'],
            ],
            'kebijakan-privasi' => [
                'title' => 'Kebijakan Privasi',
                'lead' => 'Pabalu menjaga data bisnis dan data pelanggan Anda. Halaman ini memberi gambaran komitmen kami.',
                'icon' => 'i-shield',
                'points' => ['Data transaksi disimpan rapi', 'Akses dibatasi per akun', 'Hubungi kami untuk pertanyaan data'],
            ],
            'makanan' => [
                'title' => 'Makanan',
                'lead' => 'Kategori etalase untuk menu siap saji seperti nasi goreng, ayam geprek, dan nasi ayam bakar.',
                'icon' => 'i-utensils',
                'points' => ['Menu utama dan lauk', 'Harga jelas di etalase', 'Cocok untuk warung & kafe'],
            ],
            'sembako' => [
                'title' => 'Sembako',
                'lead' => 'Kategori kebutuhan harian yang sering dibeli pelanggan, mulai dari bahan pokok sampai perlengkapan dapur.',
                'icon' => 'i-box',
                'points' => ['Kebutuhan harian', 'Stok mudah dipantau', 'Cocok untuk retail'],
            ],
            'minuman' => [
                'title' => 'Minuman',
                'lead' => 'Kategori untuk coffee, non coffee, signature drink, dan dessert yang bisa tampil menarik di etalase.',
                'icon' => 'i-coffee',
                'points' => ['Coffee dan non coffee', 'Signature drink', 'Dessert pelengkap'],
            ],
            'jasa-sewa' => [
                'title' => 'Jasa Sewa',
                'lead' => 'Kategori untuk kendaraan, peralatan, dan layanan sewa lain dengan pengelolaan booking dan deposit.',
                'icon' => 'i-car',
                'points' => ['Sewa kendaraan', 'Sewa peralatan', 'Booking & deposit tercatat'],
            ],
            'hubungi-kami' => [
                'title' => 'Hubungi Kami',
                'lead' => 'Butuh bantuan memilih paket, migrasi data, atau menyesuaikan alur usaha? Chat tim Pabalu lewat WhatsApp.',
                'icon' => 'i-phone',
                'points' => ['Konsultasi kebutuhan usaha', 'Bantuan migrasi & implementasi', 'Balasan cepat via WhatsApp'],
            ],
            'paket-harga' => [
                'title' => 'Paket & Harga',
                'lead' => 'Paket Free gratis untuk satu outlet. Paket Pro menambahkan multi-outlet, laporan lanjutan, dan fitur sesuai jenis usaha.',
                'icon' => 'i-receipt',
                'points' => ['Free: satu outlet tanpa biaya', 'Pro: sesuai kebutuhan bisnis', 'Diskusi harga langsung dengan tim'],
            ],
        ],
    ],
];
