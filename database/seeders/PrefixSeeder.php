<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin\SystemConfiguration\Prefix;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PrefixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Prefix::insert([
            [
                'prefix_name' => 'project',
                'prefix_style' => 'PRJ-DDMM-00001',
                'prefix_format' => 'CODE-DDMM-01',
                'prefix_code' => 'PRJ',
                'separators' => '/',
                'digit_limit' => 5,
            ],
            [
                'prefix_name' => 'investor',
                'prefix_style' => 'INV-DDMM-00001',
                'prefix_format' => 'CODE-DDMM-01',
                'prefix_code' => 'INV',
                'separators' => '-',
                'digit_limit' => 5,
            ],
        ]);
    }
}
