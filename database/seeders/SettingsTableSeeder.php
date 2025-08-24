<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $imageUrl = ('web/img/logo.png');

        Setting::create(['key' => 'app_name', 'value' => 'HMIS']);
        Setting::create(['key' => 'app_logo', 'value' => $imageUrl]);
        Setting::create(['key' => 'company_name', 'value' => 'SLMC Healthpost']);
        Setting::create(['key' => 'current_currency', 'value' => 'kes']);
        Setting::create(['key' => 'hospital_address', 'value' => 'Miti Mingi, Nakuru']);
        Setting::create(['key' => 'hospital_email', 'value' => 'silvansowino1@gmail.com']);
        Setting::create(['key' => 'hospital_phone', 'value' => '+254703527474']);
        Setting::create(['key' => 'hospital_from_day', 'value' => 'Mon to Fri']);
        Setting::create(['key' => 'hospital_from_time', 'value' => '9 AM to 9 PM']);
    }
}
