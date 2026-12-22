<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
    'name', 'description', 'due_date', 'status', 'priority', 'user_id', 'event_id',
    
];
protected $casts = [
    'due_date' => 'date',
];

public function statusLabel(): string
{
    if (is_null($this->status)) {
        return 'Not started';
    }

    return $this->status ? 'Completed' : 'In progress';
}

public function priorityLabel(): string
{
    return [1 => 'Low', 2 => 'Medium', 3 => 'High'][$this->priority] ?? '-';
}

public function event()
{
    return $this->belongsTo(Event::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}
}
