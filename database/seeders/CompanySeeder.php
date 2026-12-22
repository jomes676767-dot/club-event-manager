<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 3) as $i) {
            Company::updateOrCreate(
                ['email' => "info@sponsor$i.example.com"],
                [
                    'name' => "Sponsor $i",
                    'address' => "Address $i",
                    'website' => "https://sponsor$i.example.com",
                ]
            );
        }
    }
}
