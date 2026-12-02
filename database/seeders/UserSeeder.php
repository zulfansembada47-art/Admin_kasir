<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => "Anjelica",
            'email' => "anjel@gmail.com",
            'password' => 'password'
        ]);

        User::create([
            'name' => "Denis",
            'email' => "denis@gmail.com",
            'password' => 'password'
        ]);

        User::create([
            'name' => "Zulfan",
            'email' => "zulfan@gmail.com",
            'password' => 'password'
        ]);
    }
}
