<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banner;
use App\Models\Seo;

class SeoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'name' => 'Home',
                'title' => 'Home',
                'slug' => 'home',
            ],
            [
                'name' => 'About Us',
                'title' => 'About Us',
                'slug' => 'about-us',
            ],
            [
                'name' => 'Contact Us',
                'title' => 'Contact Us',
                'slug' => 'contact-us',
            ],
            [
                'name' => 'Drive',
                'title' => 'Drive',
                'slug' => 'drive',
            ],
            [
                'name' => 'Terms and Conditions',
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
            ],
            [
                'name' => 'Privacy Policy',
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
            ],
        ];
        foreach ($datas as $data) {
            Seo::create($data);
        }
    }
}
