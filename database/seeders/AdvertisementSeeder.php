<?php

namespace Database\Seeders;

use App\Models\Website\Advertisement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AdvertisementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        Advertisement::create([
            'title' => $faker->sentence,

        ]);
    }
}
