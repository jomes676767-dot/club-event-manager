@extends('layouts.app')

@section('title', 'Events')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Events</h3>
    @if (auth()->user()->canCreateEvents())
        <a href="{{ route('events.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>New event
        </a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Club</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Registered</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $event) }}"
                               class="fw-semibold text-decoration-none">{{ $event->title }}</a>
                        </td>
                        <td>
                            <span class="badge text-bg-light border">{{ $event->club->name }}</span>
                        </td>
                        <td>
                            <i class="bi bi-calendar3 text-muted me-1"></i>{{ $event->event_date->format('d M Y') }}
                            @if ($event->hasPassed())
                                <span class="badge text-bg-secondary ms-1">Passed</span>
                            @else
                                <span class="badge text-bg-success ms-1">Upcoming</span>
                            @endif
                        </td>
                        <td>
                            <i class="bi bi-geo-alt text-muted me-1"></i>{{ $event->location ?? '-' }}
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                                <i class="bi bi-people-fill me-1"></i>{{ $event->attendees_count }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if (auth()->user()->canManageEvent($event))
                                <a href="{{ route('events.edit', $event) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>No events yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $events->links() }}
</div>
@endsection