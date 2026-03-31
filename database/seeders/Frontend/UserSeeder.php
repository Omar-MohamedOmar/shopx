<?php

namespace Database\Seeders\Frontend;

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
            'name'=> 'Test User',
            'email'=> 'test@gmail.com',
            'password'=> Hash::make('password')
        ]);

        User::create([
            'name'=> 'Vendor User',
            'email'=> 'vendor@gmail.com',
            'password'=> Hash::make('password'),
            'user_type' => 'vendor'
        ]);
    }
}
