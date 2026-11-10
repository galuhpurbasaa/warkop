<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // Menu Kopi
            [
                'category' => 'Kopi',
                'name' => 'Kopi Hitam',
                'price' => 5000,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Kopi Susu',
                'price' => 8000,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Kopi Susu Aren',
                'price' => 15000,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Americano',
                'price' => 12000,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Cappuccino',
                'price' => 15000,
            ],

            // Menu Non Kopi (Nama disamakan menjadi 'Non Kopi')
            [
                'category' => 'Non Kopi',
                'name' => 'Es Teh Manis',
                'price' => 5000,
            ],
            [
                'category' => 'Non Kopi',
                'name' => 'Lemon Tea',
                'price' => 8000,
            ],
            [
                'category' => 'Non Kopi',
                'name' => 'Cokelat Panas',
                'price' => 10000,
            ],
            [
                'category' => 'Non Kopi',
                'name' => 'Matcha Latte',
                'price' => 15000,
            ],
            [
                'category' => 'Non Kopi',
                'name' => 'Susu Cokelat',
                'price' => 10000,
            ],

            // Makanan
            [
                'category' => 'Makanan',
                'name' => 'Indomie Goreng',
                'price' => 10000,
            ],
            [
                'category' => 'Makanan',
                'name' => 'Indomie Kuah',
                'price' => 10000,
            ],
            [
                'category' => 'Makanan',
                'name' => 'Roti Bakar',
                'price' => 12000,
            ],
            [
                'category' => 'Makanan',
                'name' => 'Pisang Goreng',
                'price' => 10000,
            ],
            [
                'category' => 'Makanan',
                'name' => 'Kentang Goreng',
                'price' => 12000,
            ],
        ];

        foreach ($menus as $menu) {
            // Menggunakan firstOrCreate agar otomatis membuat kategori jika belum ada di DB
            $category = Category::firstOrCreate([
                'name' => $menu['category']
            ]);

            Product::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'name' => $menu['name'],
                ],
                [
                    'price' => $menu['price'],
                    'status' => 'tersedia',
                    'description' => null,
                    'image' => null,
                ]
            );
        }
    }
}