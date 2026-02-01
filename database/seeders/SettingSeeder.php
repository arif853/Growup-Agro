<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            'company_name' => "GrowUp Agrotech limited",
            'slogan' =>"Invest in agriculture",
            'address' => "Ambon Complex 99, Mohakhali C/A, Dhaka",
            'company_bank_info' => "&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;color: #e03e2d;&quot;&gt;&lt;span style=&quot;color: #2dc26b;&quot;&gt;আপনার মোবাইল এর ibanking এ্যাপস এর মাধ্যমে NPSB করে ফান্ড ট্রান্সফার করে এবং জমা স্লিপ এর ছবি আপলোড করে ওয়ালেট রিচার্জ করতে পারেন&lt;/span&gt;।&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;\r\n&lt;p&gt;1) Bank Name: The City Bank&lt;/p&gt;\r\n&lt;p&gt;A/C Name: Growup Agrotech Limited&lt;/p&gt;\r\n&lt;p&gt;A/C No: 1454253017001&lt;/p&gt;\r\n&lt;p&gt;Branch: Gulshan 1, Head Office&lt;/p&gt;\r\n&lt;p&gt;Routing No: 225272684&lt;/p&gt;\r\n&lt;p&gt;&amp;nbsp;&lt;/p&gt;\r\n&lt;p&gt;2) Bank Name: Brac Bank&lt;/p&gt;\r\n&lt;p&gt;A/C Name: Grow Up Trading&lt;/p&gt;\r\n&lt;p&gt;A/C No: 2062538240001&lt;/p&gt;\r\n&lt;p&gt;Branch: Bogra Branch.&lt;/p&gt;\r\n&lt;p&gt;Routing No: 060100379&lt;/p&gt;\r\n&lt;p&gt;Branch Code: 0701&lt;/p&gt;\r\n&lt;p&gt;&amp;nbsp;&lt;/p&gt;\r\n&lt;p&gt;&amp;nbsp;&lt;/p&gt;\r\n&lt;p&gt;&amp;nbsp;&lt;/p&gt;",
            'website' => "https://growupagro.tech",
            'contact_no' => "+8801713269591",
            'email' => "info@growupagro.tech",
            'facebook' => "https://www.facebook.com/GrowupAgroTech",
            'youtube' => "https://www.youtube.com/@GrowupAgroTech",
            'linkedin' => "https://linkedin.com/company/growupagrotech" ,
            'logo' => "/public/images/settings/1bbaae21cc61a24497338d08eb6cf2c9_Growup Logo 280 x 71.png",
            'favicon' => "/public/images/settings/a979455f2f58b6a62a08faf6bee1ad98_f92399f06cc1d9bdd3743def29477399_icon@4x.png",
            'app_login_banner' => "/public/images/settings/832271b1278159d6c5cdc3f02a7939cf_WhatsApp Image 2024-01-01 at 06.55.54_54ba556b.jpg",
            'app_login_logo' => "/public/images/settings/2f249c9ce8a72e1c10638853572caf5c_Growup Logo 280 x 71.png",
            'growup_invoice_logo' => "/public/images/settings/0f6bbf6ebf50ffebeb85c95eade3b428_Growup Logo 280 x 71.png",
        ]);
    }
}
