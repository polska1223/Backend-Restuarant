<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@thaiorchid.nl'],
            [
                'name' => 'Restaurant Owner',
                'password' => Hash::make('password123'),
            ]
        );

        $dishes = [
            [
                'name' => 'Pad Thai',
                'description' => 'Stir fried rice noodles with chicken, egg, bean sprouts and peanuts.',
                'price' => 15.50,
                'image' => 'https://images.unsplash.com/photo-1559314809-0f31657def5e?auto=format&fit=crop&w=1200&q=80',
                'category' => 'Noodles',
                'is_featured' => true,
            ],
            [
                'name' => 'Green Curry',
                'description' => 'Spicy green curry with jasmine rice, vegetables and coconut milk.',
                'price' => 17.00,
                'image' => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?auto=format&fit=crop&w=1200&q=80',
                'category' => 'Curry',
                'is_featured' => true,
            ],
            [
                'name' => 'Tom Yum Soup',
                'description' => 'Traditional hot and sour soup with shrimp, mushrooms and fresh herbs.',
                'price' => 9.50,
                'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1200&q=80',
                'category' => 'Soup',
                'is_featured' => false,
            ],
            [
                'name' => 'Mango Sticky Rice',
                'description' => 'Sweet coconut sticky rice served with fresh mango.',
                'price' => 7.50,
                'image' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80',
                'category' => 'Dessert',
                'is_featured' => true,
            ],
        ];

        foreach ($dishes as $dish) {
            Dish::updateOrCreate(['name' => $dish['name']], $dish);
        }
    }
}
