<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         \App\Models\User::create([
            'name' => 'Hasna Rouissi',
            'email' => 'hasna@laravel.com',
            'password'=> Hash::make('secret')
        ]);

        \App\Models\User::create([
            'name' => 'Yazan Rouissi',
            'email' => 'yazan@laravel.com',
            'password'=> Hash::make('passcode')
        ]);
    }
}
