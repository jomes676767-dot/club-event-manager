<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Company;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('club')
            ->withCount('attendees')
            ->orderBy('event_date')
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load([
            'club',
            'sponsor',
            'tasks' => fn ($query) => $query->orderBy('due_date')->with('user'),
        ]);
        $event->loadCount('attendees');

        $user = auth()->user();
        $canManage = $user->canManageEvent($event);

        $isRegistered = $user->role === 'student' && $event->isRegisteredBy($user);

        $attendees = $canManage
            ? $event->attendees()->orderBy('name')->get()
            : collect();

        $assignableUsers = $canManage ? $event->assignableUsers() : collect();

        return view('events.show', compact('event', 'isRegistered', 'attendees', 'assignableUsers'));
    }

    public function create()
    {
        return view('events.create', [
            'clubs' => Club::orderBy('name')->get(),
            'companies' => Company::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['club_id'] = $this->resolveClubId($request);

        $event = Event::create($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event created.');
    }

    public function edit(Event $event)
    {
        $this->authorizeManage($event);

        return view('events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
            'companies' => Company::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeManage($event);

        $data = $this->validated($request);
        $data['club_id'] = $this->resolveClubId($request);

        $event->update($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeManage($event);

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ]);
    }

    private function resolveClubId(Request $request): int
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return (int) $request->validate([
                'club_id' => ['required', 'exists:clubs,id'],
            ])['club_id'];
        }

        abort_if($user->club_id === null, 403, 'You are not assigned to a club.');

        return (int) $user->club_id;
    }

    private function authorizeManage(Event $event): void
    {
        abort_unless(auth()->user()->canManageEvent($event), 403);
    }
}