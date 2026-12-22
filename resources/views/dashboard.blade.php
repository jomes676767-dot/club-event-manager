@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $icons = [
        'Users' => ['bi-people-fill', 'primary'],
        'Clubs' => ['bi-diagram-3-fill', 'info'],
        'Events' => ['bi-calendar-event-fill', 'success'],
        'Registrations' => ['bi-person-check-fill', 'warning'],
        'Sponsors' => ['bi-building-fill', 'danger'],
        'Open tasks' => ['bi-list-check', 'secondary'],
        'Club events' => ['bi-calendar-event-fill', 'success'],
        'Upcoming events' => ['bi-calendar-check-fill', 'primary'],
        'My upcoming events' => ['bi-bookmark-star-fill', 'primary'],
        'Open for registration' => ['bi-door-open-fill', 'success'],
    ];
@endphp

<div class="hero p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h3 class="mb-1">Hello, {{ auth()->user()->name }}</h3>
        <div class="opacity-75">
            <i class="bi bi-shield-check me-1"></i>{{ ucfirst($role) }} dashboard
            @if ($role === 'officer' && auth()->user()->club)
                &middot; <i class="bi bi-people me-1"></i>{{ auth()->user()->club->name }}
            @endif
        </div>
    </div>

    <div>
        @if (auth()->user()->canCreateEvents())
            <a href="{{ route('events.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>New event
            </a>
        @else
            <a href="{{ route('events.index') }}" class="btn btn-light">
                <i class="bi bi-search me-1"></i>Browse events
            </a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach ($stats as $label => $value)
        @php
            [$icon, $color] = $icons[$label] ?? ['bi-bar-chart-fill', 'primary'];
        @endphp
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}-emphasis">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-semibold lh-1">{{ $value }}</div>
                        <div class="text-muted small">{{ $label }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($role === 'student')
    @include('partials._events-table', [
        'title' => 'My upcoming events',
        'events' => $upcoming,
        'emptyText' => 'You have not registered for any upcoming event.',
    ])

    @include('partials._events-table', [
        'title' => 'Open for registration',
        'events' => $available,
        'emptyText' => 'No other upcoming events right now.',
    ])
@else
    @include('partials._events-table', [
        'title' => 'Upcoming events',
        'events' => $upcoming,
        'emptyText' => 'No upcoming events.',
    ])
@endif
@endsection