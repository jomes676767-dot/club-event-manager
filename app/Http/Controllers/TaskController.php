<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $data = $this->validated($request, $event);
        $data['event_id'] = $event->id;

        Task::create($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Task added.');
    }

    public function edit(Task $task)
    {
        $this->authorizeEvent($task->event);

        return view('tasks.edit', [
            'task' => $task,
            'users' => $task->event->assignableUsers(),
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeEvent($task->event);

        $task->update($this->validated($request, $task->event));

        return redirect()->route('events.show', $task->event_id)
            ->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeEvent($task->event);

        $eventId = $task->event_id;
        $task->delete();

        return redirect()->route('events.show', $eventId)
            ->with('success', 'Task deleted.');
    }

    private function validated(Request $request, Event $event): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:0,1'],
            'priority' => ['required', 'in:1,2,3'],
            'user_id' => ['nullable', Rule::in($event->assignableUsers()->pluck('id')->all())],
        ]);
    }

    private function authorizeEvent(Event $event): void
    {
        abort_unless(auth()->user()->canManageEvent($event), 403);
    }
}