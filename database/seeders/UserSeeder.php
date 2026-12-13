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
            'role_id' => fake()->numberBetween(1,3),
            'name' => 'John Doe',
            'email' => 'johnd@example.com',
            'password' => Hash::make('password')
        ]);
    }
}
