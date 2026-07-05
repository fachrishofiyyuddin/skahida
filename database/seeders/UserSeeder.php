<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin
        DB::table('users')->insert([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@example.com',
            'role' => 'superadmin',
            'password' => Hash::make('jAbn@G8@Bx3d'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Admin
        DB::table('users')->insert([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Authors
        $authors = [
            ['name' => 'Author Humas', 'username' => 'author_humas', 'email' => 'author_humas@example.com', 'team' => 'humas'],
            ['name' => 'Author Tim Konten', 'username' => 'author_konten', 'email' => 'author_konten@example.com', 'team' => 'konten'],
            ['name' => 'Author Tim Seni', 'username' => 'author_seni', 'email' => 'author_seni@example.com', 'team' => 'seni'],
        ];

        foreach ($authors as $author) {
            DB::table('users')->insert([
                'name' => $author['name'],
                'username' => $author['username'],
                'email' => $author['email'],
                'role' => 'author',
                'team' => $author['team'],
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
