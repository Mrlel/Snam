<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nom' => 'Mrlela',
            'email' => 'dominiklela456@gmail.com',
            'password' => bcrypt('abc@1234'),
            'role' => 'admin',
        ]);

    }
}
