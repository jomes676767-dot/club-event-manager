@extends('layouts.app')

@section('title', $event->title)

@section('content')
<a href="{{ route('events.index') }}" class="btn btn-link px-0 mb-2">&larr; Back to events</a>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h3>{{ $event->title }}</h3>
                <p class="text-muted mb-3">Organized by {{ $event->club->name }}</p>
            </div>

            @if (auth()->user()->canManageEvent($event))
                <div class="d-flex gap-2">
                    <a href="{{ route('events.edit', $event) }}"
                       class="btn btn-outline-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('events.destroy', $event) }}"
                          onsubmit="return confirm('Delete this event?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                </div>
            @endif
        </div>

        <dl class="row mb-3">
            <dt class="col-sm-3">Date</dt>
            <dd class="col-sm-9">{{ $event->event_date->format('l, d M Y') }}</dd>

            <dt class="col-sm-3">Location</dt>
            <dd class="col-sm-9">{{ $event->location ?? '-' }}</dd>

            <dt class="col-sm-3">Sponsor</dt>
            <dd class="col-sm-9">{{ $event->sponsor?->name ?? 'No sponsor' }}</dd>

            <dt class="col-sm-3">Registered</dt>
            <dd class="col-sm-9">{{ $event->attendees_count }} student(s)</dd>

            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9">{{ $event->description ?? '-' }}</dd>
        </dl>

        @if (auth()->user()->role === 'student')
            @if ($isRegistered)
                <form method="POST" action="{{ route('events.unregister', $event) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Cancel my registration</button>
                </form>
            @elseif ($event->hasPassed())
                <span class="badge text-bg-secondary">This event has passed</span>
            @else
                <form method="POST" action="{{ route('events.register', $event) }}">
                    @csrf
                    <button class="btn btn-success">Register for this event</button>
                </form>
            @endif
        @endif
    </div>
</div>

@if (auth()->user()->canManageEvent($event))
    <div class="card shadow-sm">
        <div class="card-header">Registered students ({{ $attendees->count() }})</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered on</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendees as $attendee)
                        <tr>
                            <td>{{ $attendee->name }}</td>
                            <td>{{ $attendee->email }}</td>
                            <td>{{ $attendee->pivot->created_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                Nobody has registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@if (auth()->user()->canManageEvent($event))
    <div class="card shadow-sm mt-4">
        <div class="card-header">Event tasks ({{ $event->tasks->count() }})</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Task</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Assigned to</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($event->tasks as $task)
                        <tr>
                            <td>{{ $task->name }}</td>
                            <td>{{ $task->due_date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $task->statusLabel() }}</td>
                            <td>{{ $task->priorityLabel() }}</td>
                            <td>{{ $task->user?->name ?? 'Unassigned' }}</td>
                            <td class="text-end">
                                <a href="{{ route('tasks.edit', $task) }}"
                                   class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No tasks yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body border-top">
            <h6 class="mb-3">Add a task</h6>
            <form method="POST" action="{{ route('events.tasks.store', $event) }}">
                @csrf
                @include('tasks._form', ['task' => null, 'users' => $assignableUsers])
                <button class="btn btn-primary">Add task</button>
            </form>
        </div>
    </div>
@endif
@endsection