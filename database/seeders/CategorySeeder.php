<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'T-Shirts', 'description' => 'Casual and comfortable t-shirts for everyday wear'],
            ['name' => 'Jeans', 'description' => 'Denim pants for all occasions'],
            ['name' => 'Dresses', 'description' => 'Beautiful dresses for women'],
            ['name' => 'Jackets', 'description' => 'Stylish jackets and coats'],
            ['name' => 'Shoes', 'description' => 'Footwear for men and women'],
            ['name' => 'Bags', 'description' => 'Fashionable bags and accessories'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}