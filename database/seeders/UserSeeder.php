<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminUser= User::create([
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => 'Acuity##22',
            'phone' => '9876545676',
            'is_signup_completed' => 1,
            'active' => 1,
            'is_verified' => 1,
        ]);
        $superAdminUser->assignRole('SUPER-ADMIN');
        Setting::create(['email' => "admin@gmail.com"]);
    }
}
