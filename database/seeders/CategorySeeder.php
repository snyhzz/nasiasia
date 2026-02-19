<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Rice Bowl',
                'slug' => 'rice-bowl',
                'description' => 'Nasi bowl dengan berbagai pilihan topping protein dan sayuran segar. Praktis, mengenyangkan, dan bergizi.',
                'icon' => '🍚',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Healthy Food',
                'slug' => 'healthy-food',
                'description' => 'Menu sehat dengan nutrisi seimbang. Dilengkapi label nutrisi lengkap untuk gaya hidup sehat Anda.',
                'icon' => '🥗',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Snack Box',
                'slug' => 'snack-box',
                'description' => 'Paket snack praktis untuk acara meeting, seminar, atau gathering. Higienis dan siap saji.',
                'icon' => '📦',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Tumpeng',
                'slug' => 'tumpeng',
                'description' => 'Tumpeng nasi kuning untuk berbagai acara syukuran, ulang tahun, dan perayaan khusus.',
                'icon' => '🎉',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Paket Event',
                'slug' => 'paket-event',
                'description' => 'Paket catering lengkap untuk event komunitas, kantor, dan gathering. Minimum order 10 porsi.',
                'icon' => '🎪',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
