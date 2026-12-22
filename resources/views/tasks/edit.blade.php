@extends('layouts.app')

@section('title', 'Edit task')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Edit task</h4>

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')
            @include('tasks._form')
            <button class="btn btn-primary">Save changes</button>
            <a href="{{ route('events.show', $task->event_id) }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection