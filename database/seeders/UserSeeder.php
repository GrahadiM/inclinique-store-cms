<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Inclinique Store',
            'email' => 'admin@incliniquestore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
            'remember_token' => Str::random(10),
        ]);

        // Create sample staff users
        User::create([
            'name' => 'Staff Inclinique Store',
            'email' => 'staff@incliniquestore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'staff',
            'remember_token' => Str::random(10),
        ]);

        // Create sample manager users
        User::create([
            'name' => 'Manager Inclinique Store',
            'email' => 'manager@incliniquestore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'manager',
            'remember_token' => Str::random(10),
        ]);

        // Create sample member users
        User::create([
            'name' => 'Member Inclinique Store',
            'email' => 'member@incliniquestore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'member',
            'remember_token' => Str::random(10),
        ]);

        // Create sample customer users
        User::create([
            'name' => 'Customer Inclinique Store',
            'email' => 'customer@incliniquestore.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'customer',
            'remember_token' => Str::random(10),
        ]);

        $userCount = User::count();
        $this->command->info("✅ $userCount User berhasil dibuat dengan role admin, staff, manager, member, dan customer!");
    }
}
