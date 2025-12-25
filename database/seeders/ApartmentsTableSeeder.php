<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Apartment;

class ApartmentsTableSeeder extends Seeder
{
    public function run()
    {
        Apartment::create([
            'owner_id' => 2, // رقم الـ owner
            'title' => 'شقة جميلة في دمشق',
            'description' => 'شقة واسعة ومريحة في قلب المدينة.',
            'governorate' => 'دمشق',
            'city' => 'دمشق',
            'address' => 'الزاهرة، شارع الثورة',
            'price_per_night' => 50.00,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 80.5,
            'max_guests' => 4,
            'amenities' => json_encode(['WiFi', 'Air Conditioning', 'Parking']),
            'status' => 'available',
        ]);

        Apartment::create([
            'owner_id' => 2,
            'title' => 'استوديو أنيق في حلب',
            'description' => 'استوديو صغير وعملي.',
            'governorate' => 'حلب',
            'city' => 'حلب',
            'address' => 'شارع حلب القديمة',
            'price_per_night' => 35.00,
            'bedrooms' => 1,
            'bathrooms' => 1,
            'area' => 45.0,
            'max_guests' => 2,
            'amenities' => json_encode(['WiFi', 'Kitchen']),
            'status' => 'available',
        ]);
    }
}
