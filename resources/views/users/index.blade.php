@extends('layouts.app')

@section('title', 'Users')

@section('content')
<h3 class="mb-3">Users and roles</h3>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th style="width: 160px">Role</th>
                    <th style="width: 200px">Club (officers)</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <select name="role" form="user-{{ $user->id }}" class="form-select form-select-sm">
                                @foreach (['student', 'officer', 'admin'] as $role)
                                    <option value="{{ $role }}" @selected($user->role === $role)>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="club_id" form="user-{{ $user->id }}" class="form-select form-select-sm">
                                <option value="">No club</option>
                                @foreach ($clubs as $club)
                                    <option value="{{ $club->id }}" @selected($user->club_id === $club->id)>
                                        {{ $club->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td class="text-end">
                            <form id="user-{{ $user->id }}" method="POST"
                                  action="{{ route('users.update', $user) }}">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection