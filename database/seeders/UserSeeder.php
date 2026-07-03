<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@canberra.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'site_access' => null,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@canberraaccount.com'],
            [
                'name' => 'Canberra Account Editor',
                'password' => Hash::make('password'),
                'role' => UserRole::Editor,
                'site_access' => ['canberra-account'],
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ],
        );
    }
}
