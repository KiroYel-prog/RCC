@extends('layouts.app')
@section('title', 'Manage Events')
@section('page-title', 'Manage Events')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible py-2 mb-3">
    {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Tab Navigation --}}
<ul class="nav nav-tabs mb-3" id="eventTabs">
    <li class="nav-item">
        <a class="nav-link {{ request('tab') !== 'archived' ? 'active' : '' }}" href="{{ route('admin.events.index') }}">
            <i class="bi bi-calendar-event me-1"></i>Active Events
            <span class="badge bg-dark ms-1">{{ $events->total() }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') === 'archived' ? 'active' : '' }}" href="{{ route('admin.events.index', ['tab' => 'archived']) }}">
            <i class="bi bi-archive me-1"></i>Archived
            <span class="badge bg-secondary ms-1">{{ $archived->total() }}</span>
        </a>
    </li>
</ul>

{{-- Active Events Tab --}}
@if(request('tab') !== 'archived')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Active Events</h6>
            <a href="{{ route('admin.events.create') }}" class="btn btn-dark btn-sm"><i class="bi bi-plus me-1"></i>New Event</a>
        </div>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Title</th><th>Date</th><th>Location</th><th>Template</th><th>Registrations</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td>{{ $event->starts_at->format('M d, Y h:i A') }}</td>
                    <td>{{ $event->location ?? '—' }}</td>
                    <td>
                        @if($event->certificate_template)
                            <span class="badge bg-success"><i class="bi bi-check"></i> Uploaded</span>
                        @else
                            <span class="badge bg-warning text-dark">No template</span>
                        @endif
                    </td>
                    <td>{{ $event->registrations->count() }}</td>
                    <td>
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="{{ route('admin.attendance.index', $event) }}" class="btn btn-sm btn-outline-primary">Attendance</a>
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline swal-delete-form"
                              data-name="{{ $event->title }}"
                              data-message="This will archive the event. It won't be visible to members but data will be preserved.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-warning">Archive</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No active events.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $events->links() }}
    </div>
</div>

{{-- Archived Events Tab --}}
@else
<div class="card">
    <div class="card-body">
        <h6 class="fw-bold mb-3 text-muted"><i class="bi bi-archive me-1"></i>Archived Events</h6>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Title</th><th>Date</th><th>Location</th><th>Registrations</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($archived as $event)
                <tr class="text-muted">
                    <td><strong>{{ $event->title }}</strong></td>
                    <td>{{ $event->starts_at->format('M d, Y h:i A') }}</td>
                    <td>{{ $event->location ?? '—' }}</td>
                    <td>{{ $event->registrations->count() }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.events.restore', $event) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-success">Restore</button>
                        </form>
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline swal-delete-form"
                              data-name="{{ $event->title }}"
                              data-message="This will PERMANENTLY delete the event and all its data. This cannot be undone!">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete Forever</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No archived events.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $archived->appends(['tab' => 'archived'])->links() }}
    </div>
</div>
@endif

@endsection
