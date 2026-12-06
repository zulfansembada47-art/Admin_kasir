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
        $anjelica = User::create([
            'name' => "Anjelica",
            'email' => "anjel@gmail.com",
            'password' => 'password'
        ]);

        $denis= User::create([
            'name' => "Denis",
            'email' => "denis@gmail.com",
            'password' => 'password'
        ]);

        $zulfan = User::create([
            'name' => "Zulfan",
            'email' => "zulfan@gmail.com",
            'password' => 'password'
        ]);

        $zulfan->userProfile()->create([
            'bio' => 'Zulfan, Admin 1',
            'country' => 'Sleman',
            'birth_date' => '2007-03-24',
        ]);

        $anjelica->userProfile()->create([
            'bio' => 'Anjelica, Admin 2',
            'country' => 'Sleman',
            'birth_date' =>'2005-05-24',
        ]);
        $denis->userProfile()->create([
            'bio' => 'Denis, Admin 3',
            'country' => 'Sleman',
            'birth_date' => '2006-04-21',
        ]);
    }
}
