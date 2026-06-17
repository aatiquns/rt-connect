<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Ketua RT (Super Admin)',
                'email' => 'ketua@rt.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'ketua',
            ],
            [
                'name' => 'Wakil Ketua RT',
                'email' => 'wakil@rt.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'wakil',
            ],
            [
                'name' => 'Sekretaris RT',
                'email' => 'sekretaris@rt.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'sekretaris',
            ],
            [
                'name' => 'Bendahara RT',
                'email' => 'bendahara@rt.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'bendahara',
            ],
            [
                'name' => 'Warga Biasa',
                'email' => 'warga@rt.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'warga',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
