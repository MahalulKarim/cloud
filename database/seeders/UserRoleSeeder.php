<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        $admin = User::create([
            'name' => 'Administrator Storage',
            'email' => 'admin@storage.com',
            'password' => Hash::make('password123'), // Gunakan password yang aman
        ]);
        $admin->assignRole($adminRole);

        // 4. Buat User Biasa
        $regularUser = User::create([
            'name' => 'Budi User',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
        ]);
        $regularUser->assignRole($userRole);
    }
}
