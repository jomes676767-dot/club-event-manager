@extends('layouts.app')

@section('title', 'New event')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">New event</h4>

        <form method="POST" action="{{ route('events.store') }}">
            @csrf
            @include('events._form')
            <button class="btn btn-primary">Create event</button>
            <a href="{{ route('events.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection