<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing brands
        Brand::truncate();
        
        // Load data from Arabic JSON file
        $jsonPath = base_path('list_arabic.json');
        if (!file_exists($jsonPath)) {
            $this->command->error('list_arabic.json file not found!');
            return;
        }
        
        $jsonData = file_get_contents($jsonPath);
        $brands = json_decode($jsonData, true);
        
        if (!$brands) {
            $this->command->error('Failed to parse list_arabic.json file!');
            return;
        }
        
        foreach ($brands as $brandData) {
            Brand::create([
                'name' => $brandData['name'],
                'slug' => Str::slug($brandData['name']),
                'impact' => $brandData['impact'],
                'description' => $brandData['description'],
                'country' => $brandData['country'],
                'image_url' => 'images/brands/' . $brandData['image'],
                'website_url' => null, // Not in our JSON data
                'is_active' => true,
            ]);
        }
        
        $this->command->info('Successfully seeded ' . count($brands) . ' brands from list_arabic.json');
    }
}
