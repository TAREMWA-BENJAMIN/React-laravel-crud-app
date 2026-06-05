<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \App\Models\Product::create([
            'name' => 'Wireless Noise-Canceling Headphones',
            'category' => 'Electronics',
            'price' => 199.99,
            'stock' => 15,
            'description' => 'Premium over-ear wireless headphones with active noise cancellation.',
        ]);

        \App\Models\Product::create([
            'name' => 'Mechanical Gaming Keyboard',
            'category' => 'Electronics',
            'price' => 89.99,
            'stock' => 4,
            'description' => 'Tactile mechanical switches with RGB backlighting.',
        ]);

        \App\Models\Product::create([
            'name' => 'Ergonomic Office Chair',
            'category' => 'Office Supplies',
            'price' => 249.50,
            'stock' => 10,
            'description' => 'Mesh back office chair with adjustable armrests and lumbar support.',
        ]);

        \App\Models\Product::create([
            'name' => 'Designer Leather Backpack',
            'category' => 'Apparel & Fashion',
            'price' => 120.00,
            'stock' => 0,
            'description' => 'Handcrafted water-resistant leather backpack for daily commutes.',
        ]);

        \App\Models\Product::create([
            'name' => 'Stainless Steel Water Bottle',
            'category' => 'Sports & Outdoors',
            'price' => 24.99,
            'stock' => 45,
            'description' => 'Vacuum-insulated bottle that keeps drinks cold for 24 hours.',
        ]);
    }
}
