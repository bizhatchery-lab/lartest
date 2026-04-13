<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            'Classic White Cotton T-Shirt', 'Slim Fit Jeans', 'Casual Hoodie', 'Polo Shirt', 'Denim Jacket',
            'Tailored Navy Blazer', 'Formal Oxford Shirt', 'Chino Pants', 'Relaxed Fit Sweatshirt', 'Zip-Up Bomber Jacket',
            'Floral Summer Dress', 'High-Waist Trousers', 'Oversized Blazer', 'Satin Blouse', 'Ribbed Knit Top',
            'Pleated Midi Skirt', 'Cropped Cardigan', 'Linen Wide-Leg Pants', 'Classic Black Heels', 'Weekend Jumpsuit',
            'Striped Button-Up Shirt', 'Essential Crew Neck Tee', 'Washed Denim Shirt', 'Lightweight Parka', 'Printed Maxi Dress',
        ];

        $sizes = ['S', 'M', 'L', 'XL'];
        $colors = ['White', 'Black', 'Navy'];
        $categoryIds = Category::query()->pluck('id')->all();

        foreach ($products as $i => $name) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => 'Premium quality ' . strtolower($name) . ' crafted for comfort and everyday style.',
                    'price' => rand(1999, 12999) / 100,
                    'compare_price' => rand(13999, 17999) / 100,
                    'stock' => rand(3, 30),
                    'sku' => 'UT-' . str_pad((string)($i + 1), 4, '0', STR_PAD_LEFT),
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'is_active' => true,
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'position' => 0],
                ['image_path' => 'https://picsum.photos/id/' . (($i % 200) + 1) . '/400/500', 'is_primary' => true]
            );

            foreach ($sizes as $size) {
                foreach ($colors as $color) {
                    ProductVariant::updateOrCreate(
                        ['product_id' => $product->id, 'size' => $size, 'color' => $color],
                        [
                            'stock' => rand(0, 20),
                            'price_adjustment' => rand(-500, 1000) / 100,
                        ]
                    );
                }
            }
        }
    }
}
