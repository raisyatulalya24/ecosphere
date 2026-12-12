<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Ecosystems & Biodiversity', 'ecosystems-biodiversity', 'Ekosistem darat dan laut beserta keanekaragaman makhluk hidup di dalamnya.'],
            ['Climate & Atmosphere', 'climate-atmosphere', 'Cuaca, iklim, atmosfer, efek rumah kaca, dan perubahan iklim.'],
            ['Water & Oceans', 'water-oceans', 'Siklus air, sungai, danau, laut, dan peran air bagi kehidupan.'],
            ['Natural Resources & Energy', 'natural-resources-energy', 'Sumber daya alam, energi terbarukan, dan pemanfaatan yang berkelanjutan.'],
            ['Environmental Challenges & Solutions', 'environmental-challenges-solutions', 'Pencemaran, sampah, dan langkah nyata untuk melindungi bumi.'],
        ];
        foreach ($rows as $i => [$name, $slug, $desc]) {
            Category::create(['name' => $name, 'slug' => $slug, 'description' => $desc, 'sort_order' => $i + 1]);
        }
    }
}
