<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebSetting;

class WebSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WebSetting::create([
            'app_name' => 'GMIT Pelita Ne\'e',
            'tagline' => 'Gereja Yang Bercahaya',
            'description' => 'Gereja Masehi Injili di Timor (GMIT) Pelita Ne\'e adalah jemaat yang berkomitmen untuk menjadi terang bagi dunia melalui kasih Kristus.',
            'email' => 'info@gmitpelitanee.com',
            'phone' => '+62 380 123456',
            'address' => 'Jl. Raya Pelita No. 123, Kupang, Nusa Tenggara Timur',
            'facebook_url' => 'https://facebook.com/gmitpelitanee',
            'instagram_url' => 'https://instagram.com/gmitpelitanee',
            'youtube_url' => 'https://youtube.com/gmitpelitanee',
            'is_active' => true,
        ]);
    }
}
