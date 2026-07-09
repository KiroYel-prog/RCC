@extends('layouts.app')
@section('title', $event->title)
@section('page-title', 'Event Details')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">{{ $event->title }}</h4>
                <div class="text-muted small mb-3">
                    <i class="bi bi-calendar me-1"></i>{{ $event->starts_at->format('F d, Y') }}
                    &nbsp;|&nbsp;
                    <i class="bi bi-clock me-1"></i>{{ $event->starts_at->format('h:i A') }} – {{ $event->ends_at->format('h:i A') }}
                    @if($event->location)
                    &nbsp;|&nbsp;
                    <i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                    @endif
                </div>

                @if($event->description)
                <p class="mb-4">{{ $event->description }}</p>
                @endif

                @if($registration)
                    @if($registration->status === 'attended')
                        <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i>You attended this event.</div>
                    @elseif($registration->status === 'absent')
                        <div class="alert alert-danger"><i class="bi bi-x-circle me-1"></i>You were marked absent.</div>
                    @else
                        <div class="alert alert-info"><i class="bi bi-check me-1"></i>You are registered for this event.</div>
                    @endif
                @elseif($event->starts_at->isPast())
                    <div class="alert alert-secondary">This event has already passed.</div>
                @else
                    <form method="POST" action="{{ route('member.events.register', $event) }}">
                        @csrf
                        <button class="btn btn-dark"><i class="bi bi-plus me-1"></i>Register for this Event</button>
                    </form>
                @endif

                @if(session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                @endif
            </div>
        </div>
    </div>

    @if($event->latitude && $event->longitude)
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-map me-1"></i>Location</h6>
                <div id="eventMap" style="height:250px;border-radius:8px;border:1px solid #dee2e6;"></div>
                <a href="https://www.google.com/maps/search/?api=1&query={{ $event->latitude }},{{ $event->longitude }}"
                   target="_blank" class="btn btn-sm btn-outline-primary w-100 mt-2">
                    <i class="bi bi-signpost-2 me-1"></i>Get Directions
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@if($event->latitude && $event->longitude)
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var map = L.map('eventMap').setView([{{ $event->latitude }}, {{ $event->longitude }}], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom:19 }).addTo(map);
L.marker([{{ $event->latitude }}, {{ $event->longitude }}])
    .addTo(map)
    .bindPopup('<strong>{{ addslashes($event->title) }}</strong><br>{{ addslashes($event->location ?? '') }}')
    .openPopup();
</script>
@endpush
@endif
@endsection
