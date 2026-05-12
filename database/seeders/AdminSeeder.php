<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@sut.eg',
            'password' => Hash::make('123456'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Club Leader',
            'email'    => 'leader@sut.eg',
            'password' => Hash::make('123456'),
            'role'     => 'leader',
        ]);

        User::create([
            'name'     => 'Member One',
            'email'    => 'member@sut.eg',
            'password' => Hash::make('123456'),
            'role'     => 'member',
        ]);
    }
}