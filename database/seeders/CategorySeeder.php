<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Événements', 'slug' => 'evenements'],
            ['name' => 'Académique', 'slug' => 'academique'],
            ['name' => 'Vie Étudiante', 'slug' => 'vie-etudiante'],
            ['name' => 'Partenariats', 'slug' => 'partenariats'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
