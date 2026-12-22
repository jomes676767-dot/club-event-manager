<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::with('club')->orderBy('name')->get(),
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['student', 'officer', 'admin'])],
            'club_id' => ['nullable', 'exists:clubs,id'],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->with('error', 'You cannot remove your own admin role.');
        }

        if ($data['role'] === 'officer' && empty($data['club_id'])) {
            return back()->with('error', 'An officer must belong to a club.');
        }

        if ($data['role'] !== 'officer') {
            $data['club_id'] = null;
        }

        $user->update($data);

        return back()->with('success', $user->name . ' was updated.');
    }
}