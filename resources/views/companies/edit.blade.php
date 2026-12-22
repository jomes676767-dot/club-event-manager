@extends('layouts.app')

@section('title', 'Edit sponsor')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Edit sponsor</h4>

        <form method="POST" action="{{ route('companies.update', $company) }}">
            @csrf
            @method('PUT')
            @include('companies._form')
            <button class="btn btn-primary">Save changes</button>
            <a href="{{ route('companies.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection