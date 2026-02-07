<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@jerecast.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create a test creator
        User::create([
            'name' => 'Content Creator',
            'email' => 'creator@jerecast.com',
            'password' => Hash::make('creator123'),
            'role' => 'creator',
            'channel_name' => 'Awesome Creator',
            'bio' => 'I create amazing content for JereCast!',
            'email_verified_at' => now(),
        ]);

        // Create a test user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@jerecast.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Test accounts created successfully!');
        $this->command->info('👑 Admin: admin@jerecast.com / admin123');
        $this->command->info('🎥 Creator: creator@jerecast.com / creator123');
        $this->command->info('👤 User: user@jerecast.com / user123');
    }
}

