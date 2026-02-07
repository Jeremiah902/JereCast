<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $categories = [
            ['name' => 'Technology', 'icon' => 'fas fa-laptop', 'color' => '#3498db'],
            ['name' => 'Gaming', 'icon' => 'fas fa-gamepad', 'color' => '#e74c3c'],
            ['name' => 'Music', 'icon' => 'fas fa-music', 'color' => '#9b59b6'],
            ['name' => 'Education', 'icon' => 'fas fa-graduation-cap', 'color' => '#2ecc71'],
            ['name' => 'Entertainment', 'icon' => 'fas fa-film', 'color' => '#f39c12'],
            ['name' => 'Sports', 'icon' => 'fas fa-futbol', 'color' => '#e67e22'],
            ['name' => 'News', 'icon' => 'fas fa-newspaper', 'color' => '#95a5a6'],
            ['name' => 'Comedy', 'icon' => 'fas fa-laugh-squint', 'color' => '#f1c40f'],
        ];

        $category = $this->faker->randomElement($categories);

        return [
            'name' => $category['name'],
            'slug' => $this->faker->slug(),
            'description' => $this->faker->paragraph(),
            'icon' => $category['icon'],
            'color' => $category['color'],
            'is_active' => true,
        ];
    }
}
