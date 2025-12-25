<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UsersTableSeeder::class,
            ApartmentsTableSeeder::class,
            BookingsTableSeeder::class,
            ReviewsTableSeeder::class,
            FavoritesTableSeeder::class,
        ]);
    }
}
