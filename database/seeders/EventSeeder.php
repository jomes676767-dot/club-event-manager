<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Club;
use App\Models\Company;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $computerClub = Club::where('name', 'Computer Club')->first();
        $musicClub = Club::where('name', 'Music Club')->first();
        $sponsor = Company::first();

        $events = [
           ['title' => 'Laravel Workshop', 'location' => 'Room 101', 'event_date' => '2027-01-15',
            'club_id' => $computerClub->id, 'company_id' => $sponsor?->id],
            ['title' => 'Hackathon Day', 'location' => 'Main Hall', 'event_date' => '2027-02-10',
            'club_id' => $computerClub->id, 'company_id' => null],
            ['title' => 'Open Mic Night', 'location' => 'Student Center', 'event_date' => '2027-01-25',
            'club_id' => $musicClub->id, 'company_id' => null],
    ];

    foreach ($events as $event) {
        Event::updateOrCreate(
            ['title' => $event['title'], 'club_id' => $event['club_id']],
            $event + ['description' => 'Sample event for testing.']
        );
    }
    }
}
