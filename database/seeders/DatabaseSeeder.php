<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@library.com'],
            [
                'name' => 'Library Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'librarian@library.com'],
            [
                'name' => 'Main Librarian',
                'password' => Hash::make('password123'),
                'role' => 'librarian',
            ]
        );

        Student::firstOrCreate(
            ['student_number' => '2026-0001'],
            [
                'name' => 'John Cruz',
                'course' => 'BSIT',
                'year_section' => '3A',
                'email' => 'john@example.com',
            ]
        );

        Student::firstOrCreate(
            ['student_number' => '2026-0002'],
            [
                'name' => 'Maria Santos',
                'course' => 'BSBA',
                'year_section' => '2B',
                'email' => 'maria@example.com',
            ]
        );

        Student::firstOrCreate(
            ['student_number' => '2026-0003'],
            [
                'name' => 'Paolo Reyes',
                'course' => 'BSED',
                'year_section' => '1C',
                'email' => 'paolo@example.com',
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780131103627'],
            [
                'title' => 'The C Programming Language',
                'author' => 'Kernighan and Ritchie',
                'quantity' => 5,
                'available_quantity' => 5,
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780132350884'],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'quantity' => 4,
                'available_quantity' => 4,
            ]
        );

        Book::firstOrCreate(
            ['isbn' => '9780201633610'],
            [
                'title' => 'Design Patterns',
                'author' => 'Gamma et al.',
                'quantity' => 3,
                'available_quantity' => 3,
            ]
        );
    }
}