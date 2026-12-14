<?php

// Struktur kategori toko (mengikuti pola toko skate besar). Key = slug.
return [
    'tree' => [
        'skateboards' => ['label' => 'Skateboards', 'children' => [
            'decks' => 'Decks', 'completes' => 'Complete Skateboards', 'trucks' => 'Trucks', 'wheels' => 'Wheels',
            'bearings' => 'Bearings', 'griptape' => 'Griptape', 'hardware' => 'Hardware', 'risers' => 'Risers',
            'wax' => 'Wax', 'tools' => 'Tools', 'bushings' => 'Bushings', 'rails' => 'Rails',
        ]],
        'shoes' => ['label' => 'Shoes', 'children' => [
            'skate-shoes' => 'Skate Shoes', 'lifestyle-shoes' => 'Lifestyle Shoes', 'socks' => 'Socks',
        ]],
        'clothing' => ['label' => 'Clothing', 'children' => [
            't-shirts' => 'T-Shirts', 'sweatshirts' => 'Sweatshirts', 'jackets' => 'Jackets', 'jeans' => 'Jeans',
            'pants' => 'Pants', 'shorts' => 'Shorts', 'hats' => 'Hats', 'beanies' => 'Beanies',
        ]],
        'accessories' => ['label' => 'Accessories', 'children' => [
            'backpacks' => 'Backpacks + Bags', 'sunglasses' => 'Sunglasses', 'belts-wallets' => 'Belts + Wallets',
            'keychains' => 'Keychains', 'stickers' => 'Stickers', 'pins-patches' => 'Pins + Patches',
        ]],
        'protective' => ['label' => 'Protective Gear', 'children' => [
            'helmets' => 'Helmets', 'kneepads' => 'Kneepads', 'elbowpads' => 'Elbowpads', 'wristguards' => 'Wristguards',
        ]],
    ],
];
