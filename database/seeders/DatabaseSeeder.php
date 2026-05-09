<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@waterliftenergy.co.ke'],
            [
                'name' => 'Waterlift Admin',
                'password' => Hash::make('changeme123'),
                'is_admin' => true,
                'phone' => '+254700000000',
            ]
        );

        $categories = [
            ['name' => 'Elevated Towers', 'slug' => 'elevated-towers', 'description' => 'Steel elevated water storage towers for residential and commercial use.', 'sort_order' => 1],
            ['name' => 'Solar Water Heaters', 'slug' => 'solar-water-heaters', 'description' => 'Energy-efficient solar water heating systems for homes and businesses.', 'sort_order' => 2],
            ['name' => 'Heatpumps', 'slug' => 'heatpumps', 'description' => 'High-efficiency heat pump water heaters.', 'sort_order' => 3],
            ['name' => 'Booster Pumps', 'slug' => 'booster-pumps', 'description' => 'Water pressure booster pumps for reliable water flow.', 'sort_order' => 4],
        ];

        foreach ($categories as $catData) {
            Category::firstOrCreate(['slug' => $catData['slug']], $catData);
        }

        $elevated = Category::where('slug', 'elevated-towers')->first();
        $solar = Category::where('slug', 'solar-water-heaters')->first();
        $heatpumps = Category::where('slug', 'heatpumps')->first();
        $booster = Category::where('slug', 'booster-pumps')->first();

        $products = [
            ['category_id' => $elevated->id, 'name' => '500L Elevated Water Tower', 'sku' => 'ET-500', 'brand' => 'Waterlift', 'price' => 45000, 'short_description' => 'Galvanised steel elevated water tower, 500 litre capacity.', 'stock_status' => 'made_to_order', 'is_featured' => true],
            ['category_id' => $elevated->id, 'name' => '1000L Elevated Water Tower', 'sku' => 'ET-1000', 'brand' => 'Waterlift', 'price' => 75000, 'short_description' => 'Galvanised steel elevated water tower, 1000 litre capacity.', 'stock_status' => 'made_to_order', 'is_featured' => true],
            ['category_id' => $elevated->id, 'name' => '2000L Elevated Water Tower', 'sku' => 'ET-2000', 'brand' => 'Waterlift', 'price' => 120000, 'short_description' => 'Galvanised steel elevated water tower, 2000 litre capacity.', 'stock_status' => 'made_to_order'],
            ['category_id' => $solar->id, 'name' => '150L Solar Water Heater', 'sku' => 'SWH-150', 'brand' => 'Waterlift', 'price' => 55000, 'short_description' => 'Evacuated tube solar water heater, 150 litre tank.', 'stock_status' => 'in_stock', 'is_featured' => true],
            ['category_id' => $solar->id, 'name' => '200L Solar Water Heater', 'sku' => 'SWH-200', 'brand' => 'Waterlift', 'price' => 68000, 'short_description' => 'Evacuated tube solar water heater, 200 litre tank.', 'stock_status' => 'in_stock'],
            ['category_id' => $solar->id, 'name' => '300L Solar Water Heater', 'sku' => 'SWH-300', 'brand' => 'Waterlift', 'price' => 95000, 'short_description' => 'Evacuated tube solar water heater, 300 litre tank.', 'stock_status' => 'in_stock'],
            ['category_id' => $heatpumps->id, 'name' => '150L Heatpump Water Heater', 'sku' => 'HP-150', 'brand' => 'Waterlift', 'price' => 85000, 'short_description' => 'Energy-saving heatpump water heater, 150 litre capacity.', 'stock_status' => 'in_stock', 'is_featured' => true],
            ['category_id' => $heatpumps->id, 'name' => '200L Heatpump Water Heater', 'sku' => 'HP-200', 'brand' => 'Waterlift', 'price' => 105000, 'short_description' => 'Energy-saving heatpump water heater, 200 litre capacity.', 'stock_status' => 'in_stock'],
            ['category_id' => $booster->id, 'name' => 'Domestic Booster Pump 0.5HP', 'sku' => 'BP-05', 'brand' => 'Waterlift', 'price' => 12500, 'short_description' => 'Automatic water pressure booster pump, 0.5HP motor.', 'stock_status' => 'in_stock', 'is_featured' => true],
            ['category_id' => $booster->id, 'name' => 'Domestic Booster Pump 1HP', 'sku' => 'BP-10', 'brand' => 'Waterlift', 'price' => 18000, 'short_description' => 'Automatic water pressure booster pump, 1HP motor.', 'stock_status' => 'in_stock'],
            ['category_id' => $booster->id, 'name' => 'Commercial Booster Pump 2HP', 'sku' => 'BP-20', 'brand' => 'Waterlift', 'price' => 32000, 'short_description' => 'High-output commercial booster pump, 2HP motor.', 'stock_status' => 'in_stock'],
        ];

        foreach ($products as $i => $data) {
            Product::firstOrCreate(
                ['sku' => $data['sku']],
                array_merge($data, [
                    'slug' => Str::slug($data['name']),
                    'is_active' => true,
                    'sort_order' => $i,
                    'is_featured' => $data['is_featured'] ?? false,
                ])
            );
        }
    }
}
