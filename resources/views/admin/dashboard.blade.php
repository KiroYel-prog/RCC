@extends('layouts.app')
@section('title', 'Dashboard — Red Cross')
@section('page-title', 'Dashboard')

@section('content')
<div class="rc-page-header">
    <h4>Welcome back, {{ auth()->user()->name }} 👋</h4>
    <p>Here's what's happening with your events today.</p>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#CC0000,#990000)">
            <div class="stat-num">{{ $stats['total_events'] }}</div>
            <div class="stat-label">Total Events</div>
            <i class="bi bi-calendar-event stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#E53E3E,#C53030)">
            <div class="stat-num">{{ $stats['total_members'] }}</div>
            <div class="stat-label">Registered Members</div>
            <i class="bi bi-people stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#DD6B20,#C05621)">
            <div class="stat-num">{{ $stats['total_certificates'] }}</div>
            <div class="stat-label">Certificates Issued</div>
            <i class="bi bi-award stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#2D3748,#1A202C)">
            <div class="stat-num">{{ $stats['upcoming_events'] }}</div>
            <div class="stat-label">Upcoming Events</div>
            <i class="bi bi-clock stat-icon"></i>
        </div>
    </div>
</div>

{{-- Recent Events --}}
<div class="rc-card">
    <div class="rc-card-header mb-3">
        <div class="rc-card-title"><i class="bi bi-calendar-event"></i> Recent Events</div>
        <a href="{{ route('admin.events.create') }}" class="btn-rc btn">
            <i class="bi bi-plus me-1"></i>New Event
        </a>
    </div>
    <div class="p-0">
        <table class="rc-table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentEvents as $event)
                <tr>
                    <td>
                        <div class="fw-semibold" style="font-size:14px;">{{ $event->title }}</div>
                    </td>
                    <td class="text-muted small">{{ $event->starts_at->format('M d, Y h:i A') }}</td>
                    <td class="text-muted small">{{ $event->location ?? '—' }}</td>
                    <td>
                        @if($event->starts_at->isFuture())
                            <span class="rc-badge" style="background:#FFF0F0;color:#CC0000;">Upcoming</span>
                        @else
                            <span class="rc-badge" style="background:#F5F5F5;color:#888;">Completed</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.attendance.index', $event) }}" class="btn-rc-outline btn btn-sm">
                            Attendance
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="bi bi-calendar-x" style="font-size:2rem;color:#DDD;display:block;margin-bottom:8px;"></i>
                        No events yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
