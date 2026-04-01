<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserRoleTableSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(BannerSeeder::class);
        $this->call(CmsSeeder::class);
        $this->call(SeoSeeder::class);
        /* $this->call(CmsSeeder::class);
        $this->call(SeoSeeder::class); */

        
    }
}


