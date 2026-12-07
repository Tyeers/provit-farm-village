<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@provitfarmvillage.id'],
            [
                'name' => 'Admin Provit',
                'email' => 'admin@provitfarmvillage.id',
                'role' => 'admin',
                'password' => Hash::make('AdminProvit2026!'),
                'email_verified_at' => now(),
            ]
        );
    }
}