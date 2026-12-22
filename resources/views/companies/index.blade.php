@extends('layouts.app')

@section('title', 'Sponsors')

@section('content')
<h3 class="mb-3">Sponsors</h3>

<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Website</th>
                    <th>Events</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $company)
                    <tr>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->email }}</td>
                        <td>{{ $company->website ?? '-' }}</td>
                        <td>{{ $company->events_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('companies.edit', $company) }}"
                               class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('companies.destroy', $company) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this sponsor?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">No sponsors yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h6 class="mb-3">Add a sponsor</h6>
        <form method="POST" action="{{ route('companies.store') }}">
            @csrf
            @include('companies._form')
            <button class="btn btn-primary">Add sponsor</button>
        </form>
    </div>
</div>
@endsection