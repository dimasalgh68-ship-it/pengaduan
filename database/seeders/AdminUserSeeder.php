<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // buat admin
        User::create ([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),

        ]);

        // buat warga
        User::create ([
            'name' => 'warga',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin dan User accounts created suscessfully.');
        $this->command->info('Admin email: admin@example.com');
        $this->command->info('User email: user@example.com');
        $this->command->info('password for both: password123');
    }
}
