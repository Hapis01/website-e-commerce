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
        // Admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Regular user
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => bcrypt('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Purge existing products and reseed from public/img/product
        \App\Models\ProductImage::query()->delete();
        \App\Models\Product::query()->delete();

        \App\Models\Category::unguard();
        \App\Models\Product::unguard();
        $defaultCategory = \App\Models\Category::firstOrCreate(['slug' => 'umum'], ['name' => 'Umum']);

        $imageFiles = glob(public_path('img/product/*.*')) ?: [];
        foreach ($imageFiles as $path) {
            $filename = basename($path);
            $name = pathinfo($filename, PATHINFO_FILENAME);
            $slug = \Illuminate\Support\Str::slug($name);
            // Set realistic Rupiah prices between 50,000 and 100,000
            $price = rand(50000, 100000);

            $product = \App\Models\Product::create([
                'slug' => $slug,
                'name' => ucwords(str_replace(['-', '_'], ' ', $name)),
                'description' => 'Produk '.$name.' dengan kualitas terbaik.',
                'short_description' => 'Produk '.$name,
                'price' => $price,
                'compare_price' => $price + rand(5000, 20000),
                'quantity' => rand(5, 50),
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
                'category_id' => $defaultCategory->id,
                'user_id' => $admin->id,
            ]);

            \App\Models\ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'img/product/'.$filename,
                'is_primary' => true,
            ]);
        }
    }
}
