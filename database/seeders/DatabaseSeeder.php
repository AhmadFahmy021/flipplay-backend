<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed akun demo dan data awal FlipPlay. Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'User Demo', 'username' => 'user', 'email' => 'user@gmail.com', 'password' => 'user1234', 'role' => 'user'],
            ['name' => 'Creator', 'username' => 'creator', 'email' => 'creator@gmail.com', 'password' => 'creator123', 'role' => 'creator'],
            ['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@gmail.com', 'password' => 'admin123', 'role' => 'admin'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account,
            );
        }

        Category::firstOrCreate(['name' => 'Anime']);
    }
}
