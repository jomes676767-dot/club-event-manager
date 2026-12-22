<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Company;
use App\Models\Event;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $data = match ($user->role) {
            'admin' => $this->adminData(),
            'officer' => $this->officerData($user),
            default => $this->studentData($user),
        };

        return view('dashboard', $data + ['role' => $user->role]);
    }

    private function adminData(): array
    {
        return [
            'stats' => [
                'Users' => User::count(),
                'Clubs' => Club::count(),
                'Events' => Event::count(),
                'Registrations' => DB::table('registrations')->count(),
                'Sponsors' => Company::count(),
                'Open tasks' => $this->openTasks(Task::query())->count(),
            ],
            'upcoming' => Event::with('club')
                ->withCount('attendees')
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->limit(5)
                ->get(),
        ];
    }

    private function officerData(User $user): array
    {
        $clubId = $user->club_id;

        return [
            'stats' => [
                'Club events' => Event::where('club_id', $clubId)->count(),
                'Upcoming events' => Event::where('club_id', $clubId)
                    ->whereDate('event_date', '>=', today())
                    ->count(),
                'Registrations' => DB::table('registrations')
                    ->join('events', 'events.id', '=', 'registrations.event_id')
                    ->where('events.club_id', $clubId)
                    ->count(),
                'Open tasks' => $this->openTasks(
                    Task::whereHas('event', fn ($q) => $q->where('club_id', $clubId))
                )->count(),
            ],
            'upcoming' => Event::with('club')
                ->withCount('attendees')
                ->where('club_id', $clubId)
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->limit(5)
                ->get(),
        ];
    }

    private function studentData(User $user): array
    {
        return [
            'stats' => [
                'My upcoming events' => $user->events()
                    ->whereDate('event_date', '>=', today())
                    ->count(),
                'Open for registration' => Event::whereDate('event_date', '>=', today())
                    ->whereDoesntHave('attendees', fn ($q) => $q->where('users.id', $user->id))
                    ->count(),
            ],
            'upcoming' => $user->events()
                ->with('club')
                ->withCount('attendees')
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->limit(5)
                ->get(),
            'available' => Event::with('club')
                ->withCount('attendees')
                ->whereDate('event_date', '>=', today())
                ->whereDoesntHave('attendees', fn ($q) => $q->where('users.id', $user->id))
                ->orderBy('event_date')
                ->limit(5)
                ->get(),
        ];
    }

    // A task is "open" when its status is NULL (not started) or 0 (in progress).
    private function openTasks($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('status')->orWhere('status', 0);
        });
    }
}
