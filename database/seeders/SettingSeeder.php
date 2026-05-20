<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'restaurant_name' => 'Zaiqa Markaz',
            'address' => 'Allama Iqbal Rd, Muhammad Nagar Garhi Shahu, Lahore, 54000, Pakistan',
            'phone' => '03077491137',
            'tax_percentage' => '17',
            'receipt_footer' => 'Thank you for visiting Zaiqa Markaz!',
            'currency_symbol' => 'Rs.',
            'fbr_pos_fee' => '1',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
