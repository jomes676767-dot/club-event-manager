<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Club;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clubs = [
        ['name' => 'Computer Club', 'description' => 'Coding, web and tech events'],
        ['name' => 'Music Club', 'description' => 'Concerts and open mic nights'],
        ['name' => 'Sports Club', 'description' => 'Tournaments and training sessions'],
    ];

    foreach ($clubs as $club) {
        Club::updateOrCreate(['name' => $club['name']], $club);
    }
    }
}
