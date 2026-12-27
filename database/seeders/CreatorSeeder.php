<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Creator',
            'username' => 'creator',
            'email' => 'creator@gmail.com',
            'password' => 'creator123',
            'role' => 'creator',
        ]);
    }
}
