<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            ['Atasan (Kaos & Kemeja)', 'atasan', 'bx-closet'],
            ['Jaket & Sweater', 'jaket-sweater', 'bxs-t-shirt'],
            ['Celana & Rok', 'celana-rok', 'bx-shape-square'],
            ['Sepatu & Tas', 'sepatu-tas', 'bx-shopping-bag'],
            ['Elektronik', 'elektronik', 'bx-plug'],
            ['Buku & Alat Kuliah', 'buku-kuliah', 'bx-book-open'],
            ['Perabot Kos', 'perabot-kos', 'bx-bed'],
            ['Dapur & Rumah', 'dapur-rumah', 'bx-bowl-hot'],
            ['Olahraga & Hobi', 'olahraga-hobi', 'bx-dumbbell'],
        ];

        foreach ($cats as [$name, $slug, $icon]) {
            Category::create([
                'name' => $name,
                'slug' => $slug,
                'icon' => $icon,
            ]);
        }
    }
}
