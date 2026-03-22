<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Users ---
        User::factory()->owner()->create([
            'name' => 'Owner Petshop',
            'email' => 'owner@petshop.com',
        ]);

        User::factory()->admin()->create([
            'name' => 'Admin Petshop',
            'email' => 'admin@petshop.com',
        ]);

        User::factory()->create([
            'name' => 'Andi Pelanggan',
            'email' => 'pelanggan@petshop.com',
            'role' => 'pelanggan',
        ]);

        // --- Suppliers ---
        $supplierA = Supplier::create([
            'name' => 'PT Pakan Sejahtera',
            'contact_person' => 'Budi Santoso',
            'wa_number' => '081234567890',
            'address' => 'Jl. Industri No. 12, Jakarta',
        ]);

        $supplierB = Supplier::create([
            'name' => 'CV Aksesoris Hewan',
            'contact_person' => 'Siti Rahmawati',
            'wa_number' => '089876543210',
            'address' => 'Jl. Perdagangan No. 5, Bandung',
        ]);

        // --- Categories ---
        $dogFood = Category::create(['name' => 'Dog Food', 'slug' => 'dog-food']);
        $catFood = Category::create(['name' => 'Cat Food', 'slug' => 'cat-food']);
        $accessories = Category::create(['name' => 'Accessories', 'slug' => 'accessories']);

        // --- Products ---
        Product::create([
            'category_id' => $dogFood->id,
            'supplier_id' => $supplierA->id,
            'name' => 'Royal Canin Maxi Adult 15kg',
            'sku' => 'PET-0001-RC',
            'stock' => 25,
            'min_stock' => 5,
            'price' => 850000,
            'cost_price' => 650000,
        ]);

        Product::create([
            'category_id' => $dogFood->id,
            'supplier_id' => $supplierA->id,
            'name' => 'Pedigree Puppy 3kg',
            'sku' => 'PET-0002-PD',
            'stock' => 40,
            'min_stock' => 10,
            'price' => 125000,
            'cost_price' => 90000,
        ]);

        Product::create([
            'category_id' => $catFood->id,
            'supplier_id' => $supplierA->id,
            'name' => 'Whiskas Adult Tuna 7kg',
            'sku' => 'PET-0003-WK',
            'stock' => 30,
            'min_stock' => 8,
            'price' => 275000,
            'cost_price' => 200000,
        ]);

        Product::create([
            'category_id' => $catFood->id,
            'supplier_id' => $supplierA->id,
            'name' => 'Me-O Kitten Ocean Fish 1.1kg',
            'sku' => 'PET-0004-MO',
            'stock' => 50,
            'min_stock' => 10,
            'price' => 65000,
            'cost_price' => 45000,
        ]);

        Product::create([
            'category_id' => $accessories->id,
            'supplier_id' => $supplierB->id,
            'name' => 'Premium Dog Leash - Medium',
            'sku' => 'PET-0005-DL',
            'stock' => 15,
            'min_stock' => 3,
            'price' => 150000,
            'cost_price' => 95000,
        ]);

        // --- Customers ---
        Customer::create([
            'name' => 'Andi Wijaya',
            'wa_number' => '081111222333',
            'address' => 'Jl. Melati No. 8, Jakarta Selatan',
            'is_member' => true,
        ]);

        Customer::create([
            'name' => 'Dewi Lestari',
            'wa_number' => '082222333444',
            'address' => 'Jl. Mawar No. 15, Depok',
            'is_member' => false,
        ]);

        Customer::create([
            'name' => 'Rizky Pratama',
            'wa_number' => '083333444555',
            'address' => null,
            'is_member' => false,
        ]);
    }
}
