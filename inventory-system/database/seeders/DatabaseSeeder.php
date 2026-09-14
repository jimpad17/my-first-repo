<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        Product::create([
            'name' => 'Laptop Pro',
            'sku' => 'LP-001',
            'description' => 'High performance laptop',
            'category' => 'Electronics',
            'quantity' => 15,
            'reorder_level' => 5,
            'unit_price' => 35000.00,
            'supplier' => 'Tech Corp',
        ]);

        Product::create([
            'name' => 'Wireless Mouse',
            'sku' => 'WM-002',
            'description' => 'Ergonomic mouse',
            'category' => 'Accessories',
            'quantity' => 3,
            'reorder_level' => 5,
            'unit_price' => 750.00,
            'supplier' => 'Gadget Store',
        ]);
    }
}