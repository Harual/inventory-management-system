<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin1@gmail.com'],
            [
                'name' => 'Admin 1',
                'password' => '12345',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin2@gmail.com'],
            [
                'name' => 'Admin 2',
                'password' => '12345',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dosen@gmail.com'],
            [
                'name' => 'Admin Dosen',
                'password' => '12345',
            ]
        );
    }
}
