<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cms;
class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'page_name' => 'Home',
                'title' => 'Home',
                'slug' => 'home',
            ],
            [
                'page_name' => 'About Us',
                'title' => 'About Us',
                'slug' => 'about-us',
            ],
            [
                'page_name' => 'Terms and Conditions',
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
            ],
            [
                'page_name' => 'Privacy Policy',
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
            ],

            [
                'page_name' => 'Drive',
                'title' => 'Drive',
                'slug' => 'drive',
            ],
            
        ];
        foreach ($datas as $data) {
            Cms::create($data);
        }
    }
}
