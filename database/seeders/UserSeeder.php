<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Thomas',
            'email' => 'thomas.raimondi14@gmail.com',
            'password' => Hash::make('$wKq3zyC$kk4Z'),
        ]);
        User::create([
            'name' => 'Mario',
            'email' => 'mario.rossi@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
