<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kopi'],
            ['name' => 'Non Kopi'],
            ['name' => 'Makanan'],
            ['name' => 'Snack'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}