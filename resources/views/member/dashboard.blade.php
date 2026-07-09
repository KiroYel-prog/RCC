@extends('layouts.app')
@section('title', 'My Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
<div class="rc-page-header">
    <h4>Hello, {{ auth()->user()->name }} 👋</h4>
    <p>Track your events, attendance, and certificates.</p>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#CC0000,#990000)">
            <div class="stat-num">{{ $registrations->count() }}</div>
            <div class="stat-label">Events Registered</div>
            <i class="bi bi-calendar-check stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#2D3748,#1A202C)">
            <div class="stat-num">{{ $registrations->where('status','attended')->count() }}</div>
            <div class="stat-label">Events Attended</div>
            <i class="bi bi-person-check stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="rc-stat-card" style="background:linear-gradient(135deg,#DD6B20,#C05621)">
            <div class="stat-num">{{ $certificates->count() }}</div>
            <div class="stat-label">Certificates Earned</div>
            <i class="bi bi-award stat-icon"></i>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- My Registrations --}}
    <div class="col-md-7">
        <div class="rc-card h-100">
            <div class="rc-card-header mb-0 pb-3">
                <div class="rc-card-title"><i class="bi bi-calendar-event"></i> My Registrations</div>
                <a href="{{ route('member.events.index') }}" class="btn-rc-outline btn btn-sm">Browse Events</a>
            </div>
            <table class="rc-table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                    <tr>
                        <td class="fw-semibold" style="font-size:14px;">{{ $reg->event->title }}</td>
                        <td class="text-muted small">{{ $reg->event->starts_at->format('M d, Y') }}<br>{{ $reg->event->starts_at->format('h:i A') }} – {{ $reg->event->ends_at->format('h:i A') }}</td>
                        <td>
                            @if($reg->status === 'attended')
                                <span class="rc-badge" style="background:#F0FFF4;color:#22C55E;">Attended</span>
                            @elseif($reg->status === 'absent')
                                <span class="rc-badge" style="background:#FFF5F5;color:#EF4444;">
                                    Absent &nbsp;
                                    <a href="{{ route('member.events.index') }}" style="color:#CC0000;font-size:11px;">Re-register</a>
                                </span>
                            @else
                                <span class="rc-badge" style="background:#FFF7ED;color:#DD6B20;">Upcoming</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            No registrations yet. <a href="{{ route('member.events.index') }}" style="color:#CC0000;">Browse events</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- My Certificates --}}
    <div class="col-md-5">
        <div class="rc-card h-100">
            <div class="rc-card-header mb-3">
                <div class="rc-card-title"><i class="bi bi-award"></i> My Certificates</div>
                <a href="{{ route('member.certificates.index') }}" class="btn-rc-outline btn btn-sm">View All</a>
            </div>
            <div class="px-3 pb-3">
                @forelse($certificates->take(4) as $cert)
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <div>
                        <div class="fw-semibold" style="font-size:13px;">{{ $cert->event?->title ?? $cert->event_title ?? 'Certificate' }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $cert->created_at->format('M d, Y') }}</div>
                    </div>
                    <a href="{{ route('member.certificates.download', $cert) }}"
                       class="btn btn-sm"
                       style="background:#FFF0F0;color:#CC0000;border-radius:8px;font-size:12px;font-weight:600;padding:5px 12px;">
                        <i class="bi bi-download me-1"></i>PDF
                    </a>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-award" style="font-size:2rem;color:#DDD;display:block;margin-bottom:8px;"></i>
                    No certificates yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
