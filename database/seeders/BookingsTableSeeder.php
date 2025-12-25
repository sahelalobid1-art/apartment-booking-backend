<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;

class BookingsTableSeeder extends Seeder
{
    public function run()
    {
        Booking::create([
            'apartment_id' => 1,
            'tenant_id' => 3,
            'check_in_date' => '2025-12-15',
            'check_out_date' => '2025-12-20',
            'total_price' => 250.00,
            'payment_method' => 'cash',
            'status' => 'approved',
        ]);
    }
}
