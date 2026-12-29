<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'sales@cbvh.local'],
            [
                'name' => 'Showroom Sales (SAL004)',
                'password' => Hash::make('password'),
                'bc_user_id' => 'SAL004',
                'bc_salesperson_code' => 'SPE077',
                'role' => 'sales',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@cbvh.local'],
            [
                'name' => 'IT Admin (IT0004)',
                'password' => Hash::make('password'),
                'bc_user_id' => 'IT0004',
                'bc_salesperson_code' => 'SPE077',
                'role' => 'admin',
            ]
        );
    }
}
