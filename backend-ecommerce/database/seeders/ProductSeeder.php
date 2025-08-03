<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Smartwatch X1',
            'description' => 'Smartwatch canggih dengan fitur kesehatan dan notifikasi.',
            'price' => 299.99,
            'image_url' => 'https://placekitten.com/200/300?image=1',
        ]);

        Product::create([
            'name' => 'Kamera Mirrorless Pro',
            'description' => 'Kamera profesional dengan sensor besar dan lensa tajam.',
            'price' => 1499.00,
            'image_url' => 'https://placekitten.com/200/300?image=2',
        ]);

        Product::create([
            'name' => 'Speaker Bluetooth Portabel',
            'description' => 'Speaker ringkas dengan suara jernih dan daya tahan baterai lama.',
            'price' => 75.50,
            'image_url' => 'https://placekitten.com/200/300?image=3',
        ]);

        Product::create([
            'name' => 'Drone Mini Explorer',
            'description' => 'Drone kecil yang mudah diterbangkan, cocok untuk pemula.',
            'price' => 199.00,
            'image_url' => 'https://placekitten.com/200/300?image=4',
        ]);

        Product::create([
            'name' => 'Tablet Grafis Digital',
            'description' => 'Tablet untuk seniman digital, presisi tinggi dan responsif.',
            'price' => 350.00,
            'image_url' => 'https://placekitten.com/200/300?image=5',
        ]);
    }
}
