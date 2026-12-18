<?php
// Explicit development fixtures: loaded for preview. Never persisted or seeded.
$shops = [
    [
        'id' => 'kemojo-luky',
        'region_id' => 'pekanbaru',
        'region_name' => 'Kota Pekanbaru',
        'name' => 'Toko Bolu Kemojo Luky',
        'alamat' => 'Jl. Jend. Sudirman No. 71, Pekanbaru',
        'jam_buka' => '07.00–21.00 WIB',
        'telepon' => '0761-34567',
        'deskripsi' => 'Pusat oleh-oleh khas Pekanbaru legendaris yang memproduksi bolu kemojo pandan asli setiap hari.',
        'photo' => 'images/bolu-kemojo.webp',
        'maps_url' => 'https://maps.google.com/?q=Toko+Bolu+Kemojo+Luky+Pekanbaru',
        'menus' => [
            ['name' => 'Bolu Kemojo', 'category' => 'Kue Tradisional', 'price' => 35000],
        ],
    ],
    [
        'id' => 'patin-pak-itam',
        'region_id' => 'kampar',
        'region_name' => 'Kabupaten Kampar',
        'name' => 'Rumah Makan Patin Pak Itam',
        'alamat' => 'Jl. Bangkinang–Pekanbaru Km 35, Bangkinang, Kampar',
        'jam_buka' => '10.00–21.30 WIB',
        'telepon' => '0812-7654-3210',
        'deskripsi' => 'Rumah makan spesialis olahan ikan patin segar dari Sungai Kampar dengan kuah gulai asam pedas ruku-ruku autentik.',
        'photo' => 'images/gulai-patin.webp',
        'maps_url' => 'https://maps.google.com/?q=Rumah+Makan+Patin+Pak+Itam+Kampar',
        'menus' => [
            ['name' => 'Gulai Ikan Patin', 'category' => 'Makanan Utama', 'price' => 45000],
        ],
    ],
    [
        'id' => 'lopek-bingkuang',
        'region_id' => 'kampar',
        'region_name' => 'Kabupaten Kampar',
        'name' => 'Gerai Lopek Bugi Danau Bingkuang',
        'alamat' => 'Jl. Lintas Riau–Sumbar, Danau Bingkuang, Tambang, Kampar',
        'jam_buka' => '06.30–22.00 WIB',
        'telepon' => '0852-6543-9876',
        'deskripsi' => 'Sentra oleh-oleh lopek bugi ketan putih dan ketan hitam khas Kampar.',
        'photo' => 'images/lopek-bugi.webp',
        'maps_url' => 'https://maps.google.com/?q=Lopek+Bugi+Danau+Bingkuang+Kampar',
        'menus' => [
            ['name' => 'Lopek Bugi', 'category' => 'Kue Tradisional', 'price' => 20000],
        ],
    ],
    [
        'id' => 'mie-sagu-halimah',
        'region_id' => 'kepulauan-meranti',
        'region_name' => 'Kabupaten Kepulauan Meranti',
        'name' => 'Kedai Mie Sagu Selatpanjang Bu Halimah',
        'alamat' => 'Jl. Merdeka No. 12, Selatpanjang, Kepulauan Meranti',
        'jam_buka' => '08.00–22.00 WIB',
        'telepon' => '0821-4321-8765',
        'deskripsi' => 'Kedai mi sagu autentik dengan kaldu ikan teri dan bumbu sambal khas Selatpanjang.',
        'photo' => 'images/mie-sagu.webp',
        'maps_url' => 'https://maps.google.com/?q=Kedai+Mie+Sagu+Selatpanjang+Bu+Halimah',
        'menus' => [
            ['name' => 'Mie Sagu', 'category' => 'Makanan Utama', 'price' => 18000],
        ],
    ],
];

$foods = [
    [
        'id' => 'contoh-gulai',
        'name' => 'Gulai Ikan Patin',
        'region_id' => null,
        'category' => 'Makanan Utama',
        'photo' => 'images/gulai-patin.png',
        'description' => 'Gulai ikan patin adalah salah satu contoh makanan dalam rancangan SiKuliner Riau. Data asal daerah dan cerita lengkapnya menunggu verifikasi tim sebelum diterbitkan.',
        'source' => null,
        'shops' => [
            [
                'name' => 'Rumah Makan Patin Pak Itam',
                'alamat' => 'Jl. Bangkinang–Pekanbaru Km 35, Bangkinang, Kampar',
                'harga' => 45000,
                'maps_url' => 'https://maps.google.com/?q=Rumah+Makan+Patin+Pak+Itam+Kampar',
            ],
        ],
    ],
    [
        'id' => 'contoh-kemojo',
        'name' => 'Bolu Kemojo',
        'region_id' => null,
        'category' => 'Kue Tradisional',
        'photo' => 'images/bolu-kemojo.png',
        'description' => 'Kue tradisional Melayu dengan aroma pandan dan bentuk menyerupai bunga kamboja. Bolu kemojo hadir dalam berbagai perayaan. Penetapan kabupaten atau kota asal menunggu data terverifikasi dari tim.',
        'source' => 'https://ppid.riau.go.id/berita/19506/bolu-kemojo-luky--si-unik-yang-menggugah-selera?page=1',
        'shops' => [
            [
                'name' => 'Toko Bolu Kemojo Luky',
                'alamat' => 'Jl. Jend. Sudirman No. 71, Pekanbaru',
                'harga' => 35000,
                'maps_url' => 'https://maps.google.com/?q=Toko+Bolu+Kemojo+Luky+Pekanbaru',
            ],
        ],
    ],
    [
        'id' => 'contoh-mie',
        'name' => 'Mie Sagu',
        'region_id' => null,
        'category' => 'Makanan Utama',
        'photo' => 'images/mie-sagu.png',
        'description' => 'Contoh tampilan untuk mengenalkan olahan mi berbahan sagu dalam katalog. Asal kabupaten atau kota serta sejarahnya perlu dilengkapi dan diverifikasi oleh tim.',
        'source' => null,
        'shops' => [
            [
                'name' => 'Kedai Mie Sagu Selatpanjang Bu Halimah',
                'alamat' => 'Jl. Merdeka No. 12, Selatpanjang, Kepulauan Meranti',
                'harga' => 18000,
                'maps_url' => 'https://maps.google.com/?q=Kedai+Mie+Sagu+Selatpanjang+Bu+Halimah',
            ],
        ],
    ],
    [
        'id' => 'contoh-lopek',
        'name' => 'Lopek Bugi',
        'region_id' => 'kampar',
        'category' => 'Kue Tradisional',
        'photo' => null,
        'description' => 'Lopek bugi merupakan lepat ketan dari Kabupaten Kampar. Dahulu disajikan untuk kaum bangsawan, kudapan ini kemudian menjadi bagian dari perayaan adat dan keagamaan serta dikenal lebih luas oleh masyarakat.',
        'source' => 'https://tppkk.riau.go.id/post/lopek-bugi--makanan-bangsawan-yang-kini-digemari-semua-kalangan',
        'shops' => [
            [
                'name' => 'Gerai Lopek Bugi Danau Bingkuang',
                'alamat' => 'Jl. Lintas Riau–Sumbar, Danau Bingkuang, Tambang, Kampar',
                'harga' => 20000,
                'maps_url' => 'https://maps.google.com/?q=Lopek+Bugi+Danau+Bingkuang+Kampar',
            ],
        ],
    ],
];

return [
    'foods' => $foods,
    'shops' => $shops,
];
