<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'rafif@gmail.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
