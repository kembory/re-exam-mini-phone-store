<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'name' => 'iPhone 15 Pro Max',
                'description' => 'Latest flagship from Apple with A17 Pro chip, titanium design, and best camera system',
                'price' => 1199.00,
                'discount_price' => 1099.00,
                'stock' => 50,
                'image_url' => 'https://images.unsplash.com/photo-1592286927505-34d3c6f9f2d7?w=500',
                'status' => 'ACTIVE',
                'is_new' => true,
                'is_bestseller' => true,
                'is_trending' => true
            ],
            [
                'category_id' => 1,
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Premium Android flagship with S Pen, 200MP camera, and AI features',
                'price' => 1099.00,
                'discount_price' => 999.00,
                'stock' => 45,
                'image_url' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=500',
                'status' => 'ACTIVE',
                'is_new' => true,
                'is_bestseller' => true,
                'is_trending' => false
            ],
            [
                'category_id' => 1,
                'name' => 'Google Pixel 8 Pro',
                'description' => 'Pure Android experience with best computational photography and AI capabilities',
                'price' => 899.00,
                'discount_price' => 799.00,
                'stock' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=500',
                'status' => 'ACTIVE',
                'is_new' => true,
                'is_bestseller' => false,
                'is_trending' => true
            ],
            [
                'category_id' => 1,
                'name' => 'OnePlus 12',
                'description' => 'Flagship killer with Snapdragon 8 Gen 3, fast charging, and smooth display',
                'price' => 799.00,
                'discount_price' => null,
                'stock' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500',
                'status' => 'ACTIVE',
                'is_new' => false,
                'is_bestseller' => true,
                'is_trending' => true
            ],
            [
                'category_id' => 1,
                'name' => 'Xiaomi 14 Pro',
                'description' => 'Premium features at affordable price with Leica camera system',
                'price' => 699.00,
                'discount_price' => 649.00,
                'stock' => 35,
                'image_url' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?w=500',
                'status' => 'ACTIVE',
                'is_new' => true,
                'is_bestseller' => false,
                'is_trending' => false
            ],
            [
                'category_id' => 2,
                'name' => 'AirPods Pro 2',
                'description' => 'Premium wireless earbuds with active noise cancellation',
                'price' => 249.00,
                'discount_price' => 199.00,
                'stock' => 100,
                'image_url' => 'https://images.unsplash.com/photo-1606841837239-c5a1a4a07af7?w=500',
                'status' => 'ACTIVE',
                'is_new' => false,
                'is_bestseller' => true,
                'is_trending' => false
            ],
            [
                'category_id' => 2,
                'name' => 'Samsung Wireless Charger',
                'description' => 'Fast wireless charging pad for all Qi-enabled devices',
                'price' => 59.00,
                'discount_price' => 39.00,
                'stock' => 80,
                'image_url' => 'https://images.unsplash.com/photo-1591290619762-d118aeb75bda?w=500',
                'status' => 'ACTIVE',
                'is_new' => false,
                'is_bestseller' => false,
                'is_trending' => false
            ],
            [
                'category_id' => 3,
                'name' => 'iPad Pro 12.9"',
                'description' => 'Powerful tablet with M2 chip and stunning Liquid Retina XDR display',
                'price' => 1099.00,
                'discount_price' => null,
                'stock' => 25,
                'image_url' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=500',
                'status' => 'ACTIVE',
                'is_new' => true,
                'is_bestseller' => false,
                'is_trending' => true
            ],
            [
                'category_id' => 4,
                'name' => 'Apple Watch Series 9',
                'description' => 'Advanced health tracking with always-on Retina display',
                'price' => 429.00,
                'discount_price' => 379.00,
                'stock' => 60,
                'image_url' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=500',
                'status' => 'ACTIVE',
                'is_new' => true,
                'is_bestseller' => true,
                'is_trending' => true
            ],
            [
                'category_id' => 4,
                'name' => 'Samsung Galaxy Watch 6',
                'description' => 'Comprehensive health monitoring with sleek design',
                'price' => 349.00,
                'discount_price' => 299.00,
                'stock' => 55,
                'image_url' => 'https://images.unsplash.com/photo-1617625802912-cdf52d3f8e7b?w=500',
                'status' => 'ACTIVE',
                'is_new' => false,
                'is_bestseller' => false,
                'is_trending' => false
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
