<?php

/*
| Daftar brand yang ditampilkan sebagai tile di halaman kategori.
| Tampilkan hanya brand yang benar-benar Anda jual / resmi Anda distribusikan.
| Logo: simpan file di public/images/brands/{slug}.png (slug = nama brand huruf kecil, spasi jadi "-"),
| contoh: powell-peralta.png. Tanpa file logo, tile menampilkan nama brand.
| Produk akan muncul di tile brand bila kolom "brand" pada produk sama dengan nama di sini.
*/

$decks = ['Baker', 'Powell Peralta', 'Girl', 'Anti Hero', 'Zero', 'Santa Cruz', 'DGK', 'Krooked'];
$shoes = ['Adidas', 'ASICS Skateboarding', 'Converse Skateboarding', 'Emerica', 'eS', 'Etnies', 'Fallen', 'Globe',
          'Hours Is Yours', 'iPath', 'Last Resort AB', 'New Balance Numeric', 'Nike SB', 'Opus', 'Osiris', 'Vans'];

return [
    'subs' => [
        'decks'     => $decks,
        'completes' => $decks,
        'trucks'    => ['Ace', 'Bullet', 'Independent', 'Krux', 'Lurpiv', 'Mini Logo', 'Ruckus', 'Slappy', 'Tensor', 'Thunder', 'Venture'],
        'wheels'    => ['Bones', 'Alva', 'Autobahn', 'DGK', 'Enjoi', 'Mini Logo', 'OJ', 'Opera', 'Orbs', 'Pig',
                        'Portland Wheel Company', 'Powell Peralta', 'Ricta', 'Satori', 'Slime Balls', 'Snot', 'Spitfire', 'The Heated Wheel'],
        'bearings'  => ['Ace', 'Bones', 'Bronson Speed Co.', 'DGK', 'Independent', 'Meow Skateboards', 'Mini Logo', 'Modus',
                        'Olympia Supply', 'Pig', 'Shake Junt', 'Poser Patrol', 'SKF', 'Slappy', 'Spitfire', '11:11'],
        'griptape'  => ['Black Magic', 'Bones', 'Bro Style', 'Creature', 'DGK', 'Enjoi', 'Independent', 'Jessup', 'Madness',
                        'Mini Logo', 'Mob', 'Opera', 'Pepper Griptape Co', 'Powell Peralta', 'Santa Cruz', 'Shake Junt',
                        'Poser Patrol', 'Spitfire', 'Tanabata', 'Toy Machine', 'Thrasher'],
        'skate-shoes'     => $shoes,
        'lifestyle-shoes' => $shoes,
    ],

    // Deskripsi singkat di banner tiap sub-kategori (bahasa sendiri, silakan ubah)
    'descriptions' => [
        'decks'     => 'Deck skateboard dari brand pilihan. Pilih lebar deck sesuai gaya main: 8.0 inci cocok untuk kebanyakan skater street, lebih lebar untuk park dan transisi.',
        'completes' => 'Skateboard rakitan siap pakai. Deck, trucks, wheels, bearings, dan griptape sudah terpasang, tinggal meluncur.',
        'trucks'    => 'Trucks yang kuat untuk grind dan landing. Tips: lebar trucks sebaiknya mendekati lebar deck, misalnya deck 8 inci dipasangkan dengan trucks 8 inci.',
        'wheels'    => 'Wheel untuk street, park, maupun transisi. Ukuran umum 52mm sampai 54mm; angka makin kecil berarti wheel makin kecil dan ringan.',
        'bearings'  => 'Bearing adalah kunci kecepatan dan kehalusan putaran wheel. Pilih bearing berkualitas agar awet dan mudah dirawat.',
        'griptape'  => 'Griptape adalah lapisan kasar di atas deck yang menjaga kaki tetap menempel. Pilih dari berbagai motif dan brand favorit Anda.',
        'skate-shoes' => 'Sepatu yang dirancang untuk kerasnya skateboarding: sol tahan gesek, toe cap diperkuat, dan bantalan untuk impact. Dari pemula hingga skater berpengalaman.',
        'lifestyle-shoes' => 'Sneakers bergaya skate untuk dipakai sehari-hari, nyaman dan tetap tampil keren.',
        'socks'     => 'Kaus kaki nyaman untuk skating maupun harian.',
        'hardware'  => 'Baut dan mur untuk memasang trucks ke deck dengan kuat.',
        'risers'    => 'Riser pad untuk memberi jarak dan meredam benturan antara trucks dan deck.',
        'wax'       => 'Wax untuk membuat ledge, rail, dan coping lebih licin saat grind dan slide.',
        'tools'     => 'Perkakas skate untuk merakit dan merawat board Anda.',
        'bushings'  => 'Bushing pengganti untuk mengatur kekakuan turning trucks.',
        'rails'     => 'Rail pelindung tepi deck agar tahan lecet saat slide dan grind.',
        't-shirts'  => 'Kaos skate dari bahan nyaman dengan desain khas.',
        'sweatshirts' => 'Hoodie dan sweatshirt hangat untuk dipakai sehari-hari.',
        'jackets'   => 'Jaket tahan gesek dan cuaca untuk skater.',
        'helmets'   => 'Helm untuk melindungi kepala saat skating. Pilih ukuran yang pas dan kencangkan tali dengan benar.',
    ],
];
