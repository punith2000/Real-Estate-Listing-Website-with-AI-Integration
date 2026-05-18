<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PropertyType;

class PropertyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'Apartment',
            'Villa',
            'Independent House',
            'Commercial',
            'Office',
            'Land'
        ];

        foreach ($types as $type) {
            PropertyType::create([
                'name' => $type,
            ]);
        }
    }
}