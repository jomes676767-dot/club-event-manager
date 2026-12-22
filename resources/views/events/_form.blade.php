@php($event = $event ?? null)

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" value="{{ old('title', $event?->title) }}"
           class="form-control @error('title') is-invalid @enderror" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if (auth()->user()->role === 'admin')
    <div class="mb-3">
        <label class="form-label">Club</label>
        <select name="club_id" class="form-select @error('club_id') is-invalid @enderror" required>
            <option value="">-- Choose a club --</option>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}"
                    @selected(old('club_id', $event?->club_id) == $club->id)>
                    {{ $club->name }}
                </option>
            @endforeach
        </select>
        @error('club_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@else
    <p class="text-muted">Club: <strong>{{ auth()->user()->club?->name }}</strong></p>
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="event_date"
               value="{{ old('event_date', $event?->event_date?->format('Y-m-d')) }}"
               class="form-control @error('event_date') is-invalid @enderror" required>
        @error('event_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Location</label>
        <input type="text" name="location" value="{{ old('location', $event?->location) }}"
               class="form-control @error('location') is-invalid @enderror">
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Sponsor (optional)</label>
    <select name="company_id" class="form-select @error('company_id') is-invalid @enderror">
        <option value="">No sponsor</option>
        @foreach ($companies as $company)
            <option value="{{ $company->id }}"
                @selected(old('company_id', $event?->company_id) == $company->id)>
                {{ $company->name }}
            </option>
        @endforeach
    </select>
    @error('company_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $event?->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>