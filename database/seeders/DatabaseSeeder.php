<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\District;
use Illuminate\Database\Seeder;
use Database\Seeders\PurposeSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\AllCoverImagesSeeder;
use Database\Seeders\CoaAccountTypeSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // UserSeeder::class,
            // DivisionSeeder::class,
            // DistrictSeeder::class,
            // UpazilaSeeder::class,
            // RelationSeeder::class,
            // RolePermissionSeeder::class,
            // CounterSeeder::class,
            // AboutSeeder::class,
            // AdvertisementSeeder::class,
            // CoaAccountTypeSeeder::class,
            // SettingSeeder::class,
            // PurposeSeeder::class,
            // CompanyInformationSeeder::class,
            // ApplicationSettingSeeder::class,
            // BrandSettingSeeder::class,
            // CompanyDocumentSeeder::class,
            // ContactInformationSeeder::class,
            // PrefixSeeder::class,
            // TermAndConditionSeeder::class,
            // PrivacyPolicySeeder::class,
            AllCoverImagesSeeder::class
        ]);
    }
}
