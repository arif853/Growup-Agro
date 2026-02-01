<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Website\TermAndCondition;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TermAndConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TermAndCondition::create([
            'description' => 'Terms & Conditions'
        ]);
    }
}
