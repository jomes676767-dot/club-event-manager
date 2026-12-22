<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-calendar-week me-2"></i>{{ $title }}
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Club</th>
                    <th>Date</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $event) }}"
                               class="fw-semibold text-decoration-none">{{ $event->title }}</a>
                        </td>
                        <td>
                            <span class="badge text-bg-light border">{{ $event->club->name }}</span>
                        </td>
                        <td>
                            <i class="bi bi-calendar3 text-muted me-1"></i>{{ $event->event_date->format('d M Y') }}
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                                <i class="bi bi-people-fill me-1"></i>{{ $event->attendees_count }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            {{ $emptyText ?? 'Nothing to show.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>