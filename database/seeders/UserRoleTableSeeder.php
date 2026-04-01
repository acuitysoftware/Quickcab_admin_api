<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;
use Spatie\Permission\Models\Role;
class UserRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $UserTypes=['SUPER-ADMIN','SUB-ADMIN', 'DRIVER','CLIENT'];
        foreach ($UserTypes as $key => $UserType) {
            Role::create(['name' => $UserType]);
        }
    }
}
