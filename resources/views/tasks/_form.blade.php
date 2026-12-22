@php($task = $task ?? null)

<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Task</label>
        <input type="text" name="name" value="{{ old('name', $task?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Due date</label>
        <input type="date" name="due_date"
               value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}"
               class="form-control @error('due_date') is-invalid @enderror">
        @error('due_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        @php($currentStatus = (string) old('status', $task?->status))
        <select name="status" class="form-select">
            <option value="" @selected($currentStatus === '')>Not started</option>
            <option value="0" @selected($currentStatus === '0')>In progress</option>
            <option value="1" @selected($currentStatus === '1')>Completed</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Priority</label>
        @php($currentPriority = (string) old('priority', $task?->priority ?? 1))
        <select name="priority" class="form-select">
            <option value="1" @selected($currentPriority === '1')>Low</option>
            <option value="2" @selected($currentPriority === '2')>Medium</option>
            <option value="3" @selected($currentPriority === '3')>High</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Assigned to</label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">Unassigned</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}"
                    @selected((string) old('user_id', $task?->user_id) === (string) $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="2"
              class="form-control">{{ old('description', $task?->description) }}</textarea>
</div>