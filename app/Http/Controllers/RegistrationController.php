<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // The student's own list of registered events.
    public function index(Request $request)
    {
        $events = $request->user()
            ->events()
            ->with('club')
            ->orderBy('event_date')
            ->get();

        return view('registrations.index', compact('events'));
    }

    public function store(Request $request, Event $event)
    {
        if ($event->hasPassed()) {
            return back()->with('error', 'This event has already passed.');
        }

        $request->user()->events()->syncWithoutDetaching([$event->id]);

        return back()->with('success', 'You are registered for this event.');
    }

    public function destroy(Request $request, Event $event)
    {
        $request->user()->events()->detach($event->id);

        return back()->with('success', 'Your registration was cancelled.');
    }
}