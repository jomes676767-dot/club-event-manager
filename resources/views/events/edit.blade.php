@extends('layouts.app')

@section('title', 'Edit event')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Edit event</h4>

        <form method="POST" action="{{ route('events.update', $event) }}">
            @csrf
            @method('PUT')
            @include('events._form')
            <button class="btn btn-primary">Save changes</button>
            <a href="{{ route('events.show', $event) }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection