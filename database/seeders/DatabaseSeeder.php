<?php

namespace Database\Seeders;

use App\Features\Products\Domain\Product;
use App\Features\Users\Domain\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('DEMO_USER_EMAIL', 'demo@example.com')],
            [
                'name' => 'Demo User',
                'password' => Hash::make(env('DEMO_USER_PASSWORD', 'password')),
            ]
        );

        $products = [
            ['name' => 'AeroBook 13', 'specs' => ['price' => 1199, 'weight' => '2.4 lb', 'ram' => '16 GB', 'battery' => '14 hours', 'cpu' => 'Core Ultra 5']],
            ['name' => 'CodePro 14', 'specs' => ['price' => 1399, 'weight' => '3.1 lb', 'ram' => '32 GB', 'battery' => '10 hours', 'cpu' => 'Core Ultra 7']],
            ['name' => 'TravelMate Air', 'specs' => ['price' => 999, 'weight' => '2.2 lb', 'ram' => '16 GB', 'battery' => '16 hours', 'cpu' => 'Ryzen 7']],
            ['name' => 'StudioBook 15', 'specs' => ['price' => 1499, 'weight' => '3.8 lb', 'ram' => '32 GB', 'battery' => '9 hours', 'cpu' => 'Core Ultra 7']],
            ['name' => 'ThinkLite 14', 'specs' => ['price' => 1099, 'weight' => '2.9 lb', 'ram' => '16 GB', 'battery' => '12 hours', 'cpu' => 'Ryzen 5']],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], ['specs' => $product['specs']]);
        }
    }
}
