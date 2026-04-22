<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name'            => 'Admin User',
            'email'           => 'admin@styleswap.com',
            'password'        => Hash::make('password'),
            'role'            => 'admin',
            'status'          => 'active',
            'seller_verified' => true,
            'email_verified_at' => now(),
        ]);

        // Create Demo Seller
        User::create([
            'name'            => 'Demo Seller',
            'email'           => 'seller@styleswap.com',
            'password'        => Hash::make('password'),
            'role'            => 'seller',
            'status'          => 'active',
            'seller_verified' => true,
            'phone'           => '+94 77 123 4567',
            'address'         => 'Colombo 03, Sri Lanka',
            'email_verified_at' => now(),
        ]);

        // Create Demo User
        User::create([
            'name'    => 'Demo User',
            'email'   => 'user@styleswap.com',
            'password'=> Hash::make('password'),
            'role'    => 'user',
            'status'  => 'active',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Women',       'icon' => '👗', 'description' => 'Women\'s clothing and fashion'],
            ['name' => 'Men',         'icon' => '👔', 'description' => 'Men\'s clothing and fashion'],
            ['name' => 'Accessories', 'icon' => '👜', 'description' => 'Bags, jewellery, belts, and more'],
            ['name' => 'Footwear',    'icon' => '👟', 'description' => 'Shoes, sandals, and boots'],
            ['name' => 'Kids',        'icon' => '🧒', 'description' => 'Children\'s clothing'],
            ['name' => 'Sports',      'icon' => '🏃', 'description' => 'Sportswear and activewear'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'        => $cat['name'],
                'slug'        => Str::slug($cat['name']),
                'icon'        => $cat['icon'],
                'description' => $cat['description'],
                'active'      => true,
            ]);
        }

        $this->command->info('✅ Seeded: Admin, Seller, User accounts + 6 categories');
        $this->command->info('');
        $this->command->info('Login credentials:');
        $this->command->info('  Admin:  admin@styleswap.com  / password');
        $this->command->info('  Seller: seller@styleswap.com / password');
        $this->command->info('  User:   user@styleswap.com   / password');
    }
}
