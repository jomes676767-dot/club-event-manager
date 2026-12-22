<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Event extends Model
{
    protected $fillable = [
    'title', 'description', 'event_date', 'location', 'club_id', 'company_id',
];

protected $casts = [
    'event_date' => 'date',
];

public function club()
{
    return $this->belongsTo(Club::class);
}

public function sponsor()
{
    return $this->belongsTo(Company::class, 'company_id');
}

public function tasks()
{
    return $this->hasMany(Task::class);
}

public function attendees()
{
    return $this->belongsToMany(User::class, 'registrations')->withTimestamps();
}
public function hasPassed(): bool
{
    return $this->event_date->lt(today());
}

public function isRegisteredBy(User $user): bool
{
    return $this->attendees()->where('users.id', $user->id)->exists();
}
public function assignableUsers()
{
    return User::query()
        ->where(function ($query) {
            $query->where('role', 'admin')
                ->orWhere(function ($q) {
                    $q->where('role', 'officer')->where('club_id', $this->club_id);
                });
        })
        ->orderBy('name')
        ->get();
}
}
