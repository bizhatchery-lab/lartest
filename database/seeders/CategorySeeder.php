<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Men' => ['T-Shirts', 'Jeans', 'Hoodies', 'Blazers'],
            'Women' => ['Dresses', 'Tops', 'Trousers', 'Blazers'],
            'Formal' => ['Suits', 'Shirts', 'Pants'],
            'Casual' => ['Polo Shirts', 'Denim Jackets', 'Sweatshirts'],
        ];

        foreach ($tree as $categoryName => $children) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'description' => $categoryName . ' wear', 'is_active' => true]
            );

            foreach ($children as $subcategoryName) {
                Subcategory::updateOrCreate(
                    ['slug' => Str::slug($categoryName . '-' . $subcategoryName)],
                    [
                        'category_id' => $category->id,
                        'name' => $subcategoryName,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
