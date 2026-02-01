<?php

namespace Database\Seeders;

use App\Models\Website\Counter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CounterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        Counter::create([
            'title_1' => $faker->sentence,
           'amount_1' => $faker->numberBetween(1, 1000),
            'title_2' => $faker->sentence,
           'amount_2' => $faker->numberBetween(1, 1000),
            'title_3' => $faker->sentence,
           'amount_3' => $faker->numberBetween(1, 1000),
        ]);
    }
}
