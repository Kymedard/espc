<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AdminUserSeeder::class,
            PageSeeder::class,
            CategorySeeder::class,
            PostSeeder::class,
            FormationSeeder::class,
            PartnerSeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            EventSeeder::class,
            DocumentSeeder::class,
        ]);
    }
}
