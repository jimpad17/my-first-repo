<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => '2x4 Construction Lumber (8ft)',
                'sku' => 'LMB-001',
                'description' => 'Standard pine wood lumber for framing and construction.',
                'category' => 'Lumber',
                'quantity' => 25,
                'reorder_level' => 10,
                'unit_price' => 180.00,
                'supplier' => 'WoodCraft Phil',
            ],
            [
                'name' => 'Plywood (1/4")',
                'sku' => 'PLY-002',
                'description' => 'Standard utility plywood panel.',
                'category' => 'Lumber',
                'quantity' => 3, // Low stock demo
                'reorder_level' => 5,
                'unit_price' => 450.00,
                'supplier' => 'WoodCraft Phil',
            ],
            [
                'name' => 'Assorted Common Nails (1kg)',
                'sku' => 'HDW-001',
                'description' => 'Steel wire nails for general carpentry.',
                'category' => 'Hardware',
                'quantity' => 50,
                'reorder_level' => 15,
                'unit_price' => 85.00,
                'supplier' => 'MetalWorks Inc.',
            ],
            [
                'name' => 'Heavy Duty Door Hinge',
                'sku' => 'HDW-002',
                'description' => 'Stainless steel door hinge with mounting screws.',
                'category' => 'Hardware',
                'quantity' => 0, // Out of stock demo
                'reorder_level' => 8,
                'unit_price' => 120.00,
                'supplier' => 'MetalWorks Inc.',
            ],
            [
                'name' => 'Claw Hammer (16oz)',
                'sku' => 'TLS-001',
                'description' => 'Drop-forged steel head with ergonomic rubber grip handle.',
                'category' => 'Tools',
                'quantity' => 15,
                'reorder_level' => 5,
                'unit_price' => 250.00,
                'supplier' => 'HandyTools Corp',
            ],
            [
                'name' => 'Heavy Duty Hand Saw',
                'sku' => 'TLS-002',
                'description' => '20-inch sharp tooth wood cutting hand saw.',
                'category' => 'Tools',
                'quantity' => 8,
                'reorder_level' => 4,
                'unit_price' => 350.00,
                'supplier' => 'HandyTools Corp',
            ],
            [
                'name' => 'Phillips Screwdriver',
                'sku' => 'TLS-003',
                'description' => 'Magnetic tip screwdriver for general repairs.',
                'category' => 'Tools',
                'quantity' => 2, // Low stock demo
                'reorder_level' => 6,
                'unit_price' => 95.00,
                'supplier' => 'HandyTools Corp',
            ],
            [
                'name' => 'THHN Electrical Wire (#12 AWG)',
                'sku' => 'ELC-001',
                'description' => 'Copper building wire, 150 meters per roll.',
                'category' => 'Electrical',
                'quantity' => 12,
                'reorder_level' => 5,
                'unit_price' => 2200.00,
                'supplier' => 'VoltMaster Electrical',
            ],
            [
                'name' => 'Single Pole Wall Switch',
                'sku' => 'ELC-002',
                'description' => 'Standard white light switch plate.',
                'category' => 'Electrical',
                'quantity' => 30,
                'reorder_level' => 10,
                'unit_price' => 65.00,
                'supplier' => 'VoltMaster Electrical',
            ],
            [
                'name' => 'LED Bulb (9 Watts)',
                'sku' => 'ELC-003',
                'description' => 'Energy saving daylight bulb.',
                'category' => 'Electrical',
                'quantity' => 45,
                'reorder_level' => 15,
                'unit_price' => 110.00,
                'supplier' => 'VoltMaster Electrical',
            ],
            [
                'name' => 'PVC Pipe (1/2" diameter)',
                'sku' => 'PLB-001',
                'description' => 'Standard schedule 40 water pipe (10ft).',
                'category' => 'Plumbing',
                'quantity' => 25,
                'reorder_level' => 8,
                'unit_price' => 180.00,
                'supplier' => 'AquaFlow Supplies',
            ],
            [
                'name' => 'PVC Elbow Connector (1/2")',
                'sku' => 'PLB-002',
                'description' => '90-degree PVC fitting connector.',
                'category' => 'Plumbing',
                'quantity' => 4, // Low stock demo
                'reorder_level' => 10,
                'unit_price' => 15.00,
                'supplier' => 'AquaFlow Supplies',
            ],
            [
                'name' => 'Teflon Tape',
                'sku' => 'PLB-003',
                'description' => 'Thread seal tape for plumbing joints.',
                'category' => 'Plumbing',
                'quantity' => 60,
                'reorder_level' => 20,
                'unit_price' => 20.00,
                'supplier' => 'AquaFlow Supplies',
            ],
            [
                'name' => 'Latex Paint (White, 1 Gallon)',
                'sku' => 'PNT-001',
                'description' => 'Interior and exterior water-based matte finish paint.',
                'category' => 'Paint',
                'quantity' => 14,
                'reorder_level' => 5,
                'unit_price' => 650.00,
                'supplier' => 'ColorCo Paints',
            ],
            [
                'name' => 'Paint Brush (2 inches)',
                'sku' => 'PNT-002',
                'description' => 'Standard bristle brush for smooth paint application.',
                'category' => 'Paint',
                'quantity' => 18,
                'reorder_level' => 6,
                'unit_price' => 45.00,
                'supplier' => 'ColorCo Paints',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}