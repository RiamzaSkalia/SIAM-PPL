<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminUsername = env('ADMIN_USERNAME', 'admin@siam.ac.id');
        $adminPassword = env('ADMIN_PASSWORD', 'SIAMpilkom!');

        User::updateOrCreate(
            ['role' => 'admin'],
            [
                'name'     => 'Administrator SIAM',
                'username' => $adminUsername,
                'email'    => 'admin@siam.ac.id',
                'password' => Hash::make($adminPassword),
            ]
        );
    }
}