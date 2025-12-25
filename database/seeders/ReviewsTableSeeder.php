<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;

class ReviewsTableSeeder extends Seeder
{
    public function run()
    {
        Review::create([
            'booking_id' => 1,
            'apartment_id' => 1,
            'tenant_id' => 3,
            'rating' => 5,
            'comment' => 'شقة ممتازة والخدمة رائعة!',
        ]);
    }
}
