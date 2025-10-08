<?php

namespace Database\Seeders;

use App\Enums\UserPosition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Manager One', 'email' => 'manager1@example.com', 'position' => UserPosition::MANAGER],
            ['name' => 'Developer One', 'email' => 'dev1@example.com', 'position' => UserPosition::DEVELOPER],
            ['name' => 'Tester One', 'email' => 'tester1@example.com', 'position' => UserPosition::TESTER],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'position' => $u['position'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}


