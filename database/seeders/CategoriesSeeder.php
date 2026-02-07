<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        // First, truncate the table to avoid duplicates
        DB::table('categories')->truncate();
        
        $categories = [
            ['name' => 'Gaming', 'icon' => '🎮', 'color' => '#ff6b6b'],
            ['name' => 'Music', 'icon' => '🎵', 'color' => '#1dd1a1'],
            ['name' => 'Education', 'icon' => '📚', 'color' => '#3498db'],
            ['name' => 'Entertainment', 'icon' => '🎬', 'color' => '#9b59b6'],
            ['name' => 'Technology', 'icon' => '💻', 'color' => '#f39c12'],
            ['name' => 'Sports', 'icon' => '⚽', 'color' => '#2ecc71'],
            ['name' => 'Comedy', 'icon' => '😂', 'color' => '#e74c3c'],
            ['name' => 'Cooking', 'icon' => '🍳', 'color' => '#d35400'],
        ];

        foreach ($categories as $index => $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => \Illuminate\Support\Str::slug($category['name']),
                'icon' => $category['icon'],
                'color' => $category['color'],
                'order' => $index + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        $this->command->info('✅ Categories seeded successfully!');
    }
}