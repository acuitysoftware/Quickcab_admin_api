<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banner;
class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            
            [
                'page_name' => 'About Us',
                'banner_text' => 'About Us',
                'slug' => 'about-us',
            ],
            [
                'page_name' => 'Contact Us',
                'banner_text' => 'Contact Us',
                'slug' => 'contact-us',
            ],
            [
                'page_name' => 'Drive',
                'banner_text' => 'Drive',
                'slug' => 'drive',
            ],
            [
                'page_name' => 'Terms and Conditions',
                'banner_text' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
            ],
            [
                'page_name' => 'Privacy Policy',
                'banner_text' => 'Privacy Policy',
                'slug' => 'privacy-policy',
            ],
        ];

       // Google api key : AIzaSyB7nQuN36i0y_o6buVbc4GCQRo34q-yzdk
        foreach ($datas as $data) {
            Banner::create($data);
        }
    }
}
