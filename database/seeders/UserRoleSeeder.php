<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* Administrator Access */
        $roleAdmin = Role::create([
            'name' => 'admin'
        ]);
        $userAdmin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@grtech.com',
            'password' => Hash::make('password')
        ]);
        $userAdmin->assignRole($roleAdmin);

        /* User Access */
        $roleUser = Role::create([
            'name' => 'user'
        ]);
        $user = User::create([
            'name' => 'User',
            'email' => 'user@grtech.com',
            'password' => Hash::make('password')
        ]);
        $user->assignRole($roleUser);
    }
}
