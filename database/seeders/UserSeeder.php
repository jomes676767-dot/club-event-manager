<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Club;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $computerClub = Club::where('name', 'Computer Club')->first();

    User::updateOrCreate(['email' => 'admin@example.com'], [
        'name' => 'Admin',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]);

    User::updateOrCreate(['email' => 'officer@example.com'], [
        'name' => 'Computer Club Officer',
        'password' => Hash::make('password'),
        'role' => 'officer',
        'club_id' => $computerClub->id,
    ]);

    User::updateOrCreate(['email' => 'student@example.com'], [
        'name' => 'Student One',
        'password' => Hash::make('password'),
        'role' => 'student',
    ]);
    }
}
