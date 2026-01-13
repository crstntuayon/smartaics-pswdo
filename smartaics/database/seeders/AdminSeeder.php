<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::where('name', 'admin')->first();

        User::firstOrCreate(
            ['email' => 'admin@smartaics.com'],
            [
                'name' => 'System Administrator',
                'phone' => '09123456789',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id
            ]
        );
    }
}
