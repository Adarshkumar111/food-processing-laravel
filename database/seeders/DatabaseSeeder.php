<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\RawMaterial;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::updateOrCreate(
    ['email' => 'admin@foodportal.test'],
    [
        'name' => 'System Admin',
        'password' => Hash::make('secret123'),
        'role' => 'admin',
    ]
);

        // 2. Create Supplier
        $supplierUser = User::updateOrCreate(
            ['email' => 'supplier@foodportal.test'],
            [
                'name' => 'Fresh Farms Supplier',
                'password' => Hash::make('secret123'),
                'role' => 'supplier',
            ]
        );

        Supplier::create([
            'user_id' => $supplierUser->id,
            'company_name' => 'Fresh Farms Co.',
            'phone' => '+91 98765 43210',
        ]);

        // 3. Create Buyer
        User::updateOrCreate(
            ['email' => 'buyer@foodportal.test'],
            [
                'name' => 'Alice Buyer',
                'password' => Hash::make('secret123'),
                'role' => 'buyer',
            ]
        );

        // 4. Seed Raw Materials
        RawMaterial::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'Wheat',
            'quantity' => 120.5,
            'date' => date('Y-m-d'),
        ]);

        RawMaterial::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'Milk',
            'quantity' => 250.0,
            'date' => date('Y-m-d', strtotime('-1 day')),
        ]);

        RawMaterial::create([
            'supplier_id' => $supplierUser->id,
            'name' => 'Fruits (Apples)',
            'quantity' => 80.0,
            'date' => date('Y-m-d', strtotime('-2 days')),
        ]);

        // 5. Seed Processed Products
        Product::create([
            'name' => 'Premium Wheat Flour',
            'price' => 45.00,
            'stock' => 50,
            'packaging_type' => 'Paper Bag',
            'packaging_date' => date('Y-m-d'),
        ]);

        Product::create([
            'name' => 'Cheddar Cheese',
            'price' => 180.00,
            'stock' => 30,
            'packaging_type' => 'Plastic Pack',
            'packaging_date' => date('Y-m-d'),
        ]);

        Product::create([
            'name' => 'Fresh Apple Juice',
            'price' => 95.00,
            'stock' => 0, // Will show as out of stock
            'packaging_type' => 'Glass Bottle',
            'packaging_date' => date('Y-m-d', strtotime('-1 day')),
        ]);
    }
}
