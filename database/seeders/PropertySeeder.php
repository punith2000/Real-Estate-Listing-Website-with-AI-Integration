<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 8; $i++) {

            Property::create([
                'property_type_id' => rand(1, 6),
                'title' => 'Luxury Property '.$i,
                'slug' => 'luxury-property-'.$i,
                'city' => 'Bangalore',
                'price' => rand(5000000, 9000000),
                'sq_ft' => rand(1000, 3000),
                'rooms' => rand(2, 5),
                'bathrooms' => rand(1, 4),
                'description' => 'Premium property description',
                'is_featured' => rand(0,1),
            ]);
        }
    }
}