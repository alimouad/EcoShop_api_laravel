<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SpecificProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronics' => Category::query()->firstOrCreate(['name' => 'Electronics']),
            'Home' => Category::query()->firstOrCreate(['name' => 'Home']),
            'Fitness' => Category::query()->firstOrCreate(['name' => 'Fitness']),
            'Accessories' => Category::query()->firstOrCreate(['name' => 'Accessories']),
        ];

        $products = [
            [
                'name' => 'AirPods Pro 2',
                'category' => 'Electronics',
                'description' => 'Noise cancelling wireless earbuds with MagSafe charging case.',
                'image_url' => 'https://example.com/images/airpods-pro-2.jpg',
                'price' => 249.99,
                'stock' => 40,
            ],
            [
                'name' => 'iPhone 15',
                'category' => 'Electronics',
                'description' => '128GB smartphone with advanced camera and A16 chip.',
                'image_url' => 'https://example.com/images/iphone-15.jpg',
                'price' => 899.00,
                'stock' => 25,
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'category' => 'Electronics',
                'description' => 'Flagship Android phone with AMOLED display and AI features.',
                'image_url' => 'https://example.com/images/galaxy-s24.jpg',
                'price' => 849.00,
                'stock' => 30,
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'category' => 'Electronics',
                'description' => 'Premium over-ear headphones with class-leading noise cancellation.',
                'image_url' => 'https://example.com/images/sony-xm5.jpg',
                'price' => 379.00,
                'stock' => 18,
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'category' => 'Accessories',
                'description' => 'Ergonomic wireless mouse for productivity and creators.',
                'image_url' => 'https://example.com/images/mx-master-3s.jpg',
                'price' => 99.99,
                'stock' => 60,
            ],
            [
                'name' => 'Anker 65W USB-C Charger',
                'category' => 'Accessories',
                'description' => 'Compact fast charger for phones, tablets, and laptops.',
                'image_url' => 'https://example.com/images/anker-65w.jpg',
                'price' => 39.99,
                'stock' => 120,
            ],
            [
                'name' => 'Dyson V12 Detect Slim',
                'category' => 'Home',
                'description' => 'Cordless vacuum cleaner with laser dust detection.',
                'image_url' => 'https://example.com/images/dyson-v12.jpg',
                'price' => 649.00,
                'stock' => 12,
            ],
            [
                'name' => 'Philips Air Fryer XXL',
                'category' => 'Home',
                'description' => 'Large-capacity air fryer for healthier cooking.',
                'image_url' => 'https://example.com/images/air-fryer-xxl.jpg',
                'price' => 229.00,
                'stock' => 22,
            ],
            [
                'name' => 'Nespresso Vertuo Pop',
                'category' => 'Home',
                'description' => 'Single-serve coffee machine for espresso and coffee.',
                'image_url' => 'https://example.com/images/vertuo-pop.jpg',
                'price' => 129.00,
                'stock' => 35,
            ],
            [
                'name' => 'Fitbit Charge 6',
                'category' => 'Fitness',
                'description' => 'Health and fitness tracker with heart-rate and GPS.',
                'image_url' => 'https://example.com/images/fitbit-charge-6.jpg',
                'price' => 159.95,
                'stock' => 45,
            ],
            [
                'name' => 'Yoga Mat Pro 6mm',
                'category' => 'Fitness',
                'description' => 'Non-slip yoga mat with high-density cushioning.',
                'image_url' => 'https://example.com/images/yoga-mat-pro.jpg',
                'price' => 34.90,
                'stock' => 90,
            ],
            [
                'name' => 'Adjustable Dumbbells 24kg',
                'category' => 'Fitness',
                'description' => 'Space-saving dumbbells with quick weight adjustment.',
                'image_url' => 'https://example.com/images/adjustable-dumbbells.jpg',
                'price' => 299.00,
                'stock' => 14,
            ],
        ];

        foreach ($products as $product) {
            $category = $categories[$product['category']];

            Product::query()->updateOrCreate(
                [
                    'name' => $product['name'],
                    'category_id' => $category->id,
                ],
                [
                    'description' => $product['description'],
                    'image_url' => $product['image_url'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]
            );
        }
    }
}
