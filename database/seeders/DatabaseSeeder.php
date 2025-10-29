<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@elibrary.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample teacher
        User::create([
            'name' => 'Teacher Demo',
            'email' => 'teacher@elibrary.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // Create sample student
        User::create([
            'name' => 'Student Demo',
            'email' => 'student@elibrary.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'class_level' => '12th Grade',
        ]);

        $this->command->info('Sample users created!');
        $this->command->info('Admin: admin@elibrary.com / password');
        $this->command->info('Teacher: teacher@elibrary.com / password');
        $this->command->info('Student: student@elibrary.com / password');
    }
}

