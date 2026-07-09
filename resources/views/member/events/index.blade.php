@extends('layouts.app')
@section('title', 'Events')
@section('page-title', 'Events')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.leaflet-container { border-radius:8px; font-family:inherit; }
.event-card { cursor:pointer; transition:border-color .2s, box-shadow .2s; }
.event-card:hover { border-color:#0d6efd !important; box-shadow:0 2px 12px rgba(13,110,253,.12); }
.event-card.selected { border-color:#0d6efd !important; background:#f0f5ff; }
#eventMapWrapper { position:sticky; top:20px; }
</style>
@endpush

@section('content')
<div class="row g-4">

    {{-- LEFT: Events List --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar-event me-1"></i>Upcoming Events</h6>
                @forelse($upcomingEvents as $event)
                <div class="border rounded p-3 mb-3 event-card"
                     data-event-id="{{ $event->id }}"
                     data-lat="{{ $event->latitude }}"
                     data-lng="{{ $event->longitude }}"
                     data-title="{{ $event->title }}"
                     data-location="{{ $event->location }}"
                     data-date="{{ $event->starts_at->format('F d, Y h:i A') }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $event->title }}</h6>
                            <div class="text-muted small mb-1">
                                <i class="bi bi-calendar me-1"></i>{{ $event->starts_at->format('F d, Y') }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-clock me-1"></i>{{ $event->starts_at->format('h:i A') }} – {{ $event->ends_at->format('h:i A') }}
                            </div>
                            @if($event->location)
                            <div class="text-muted small mb-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                                @if($event->latitude && $event->longitude)
                                <button type="button"
                                        class="btn btn-link btn-sm p-0 ms-1 text-primary btn-view-map"
                                        data-lat="{{ $event->latitude }}"
                                        data-lng="{{ $event->longitude }}"
                                        data-title="{{ $event->title }}"
                                        data-location="{{ $event->location }}">
                                    <i class="bi bi-map me-1"></i>View on map
                                </button>
                                @endif
                            </div>
                            @endif
                            @if($event->description)
                                <p class="text-muted small mb-0">{{ Str::limit($event->description, 100) }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('member.events.register', $event) }}" class="ms-3 flex-shrink-0">
                            @csrf
                            <button class="btn btn-dark btn-sm"><i class="bi bi-plus me-1"></i>Register</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-5">
                    <i class="bi bi-calendar-x fs-2"></i><br>No upcoming events available.
                </div>
                @endforelse
            </div>
        </div>

        {{-- My Registrations --}}
        <div class="card mt-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-1"></i>My Registrations</h6>
                @forelse($myEvents as $reg)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="small fw-semibold">{{ $reg->event->title }}</div>
                        <div class="text-muted" style="font-size:11px;">
                            {{ $reg->event->starts_at->format('M d, Y') }}
                            &nbsp;{{ $reg->event->starts_at->format('h:i A') }} – {{ $reg->event->ends_at->format('h:i A') }}
                            @if($reg->event->location)
                            &nbsp;·&nbsp;<i class="bi bi-geo-alt"></i> {{ Str::limit($reg->event->location, 30) }}
                            @endif
                        </div>
                        @if($reg->event->latitude && $reg->event->longitude)
                        <button type="button" class="btn btn-link btn-sm p-0 text-primary btn-view-map"
                                data-lat="{{ $reg->event->latitude }}"
                                data-lng="{{ $reg->event->longitude }}"
                                data-title="{{ $reg->event->title }}"
                                data-location="{{ $reg->event->location }}">
                            <i class="bi bi-map me-1"></i>View on map
                        </button>
                        @endif
                    </div>
                    @if($reg->status === 'attended')
                        <span class="badge bg-success">Attended</span>
                    @elseif($reg->status === 'absent')
                        <span class="badge bg-danger">Absent</span>
                    @else
                        <span class="badge bg-warning text-dark">Registered</span>
                    @endif
                </div>
                @empty
                <p class="text-muted small text-center py-3">No registrations yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RIGHT: Map --}}
    <div class="col-md-5">
        <div id="eventMapWrapper">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-map me-1"></i>Event Location</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnMyLocation">
                            <i class="bi bi-crosshair me-1"></i>My Location
                        </button>
                    </div>

                    <div id="memberMap" style="height:350px;width:100%;border-radius:8px;border:1px solid #dee2e6;position:relative;z-index:0;"></div>

                    {{-- Event info panel --}}
                    <div id="mapEventInfo" class="mt-2 d-none">
                        <div class="border rounded p-2 bg-light">
                            <div class="fw-semibold small" id="mapEventTitle"></div>
                            <div class="text-muted small" id="mapEventDate"></div>
                            <div class="text-muted small" id="mapEventLocation"></div>
                            <div class="text-success small fw-semibold d-none" id="mapEventDistance"></div>
                            <div class="mt-2 d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-success w-100" id="btnDirections">
                                    <i class="bi bi-signpost-2 me-1"></i>Get Directions
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="mapNoLocation" class="mt-2 text-center text-muted small py-2">
                        <i class="bi bi-info-circle me-1"></i>Click "View on map" on an event to see its location.
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── Map Init ──────────────────────────────────────────
var map = L.map('memberMap').setView([14.5995, 120.9842], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(map);

setTimeout(function() { map.invalidateSize(); }, 300);

var eventMarker     = null;
var myMarker        = null;
var routeLine       = null;
var myLat           = null;
var myLng           = null;
var currentEventLat = null;
var currentEventLng = null;

// Custom icons
var eventIcon = L.divIcon({
    html: '<div style="background:#dc3545;width:14px;height:14px;border-radius:50%;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.4);"></div>',
    className: '', iconAnchor: [7,7], popupAnchor: [0,-10]
});
var myIcon = L.divIcon({
    html: '<div style="background:#0d6efd;width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 1px 6px rgba(13,110,253,.6);"></div>',
    className: '', iconAnchor: [8,8], popupAnchor: [0,-12]
});

// ── All event markers ─────────────────────────────────
var allEventMarkers = {};
@foreach($upcomingEvents as $event)
@if($event->latitude && $event->longitude)
(function() {
    var m = L.marker([{{ $event->latitude }}, {{ $event->longitude }}], { icon: eventIcon })
        .addTo(map)
        .bindPopup('<strong>{{ addslashes($event->title) }}</strong><br><small>{{ $event->starts_at->format('M d, Y h:i A') }}</small><br><small>{{ addslashes($event->location ?? '') }}</small>');
    allEventMarkers[{{ $event->id }}] = {
        marker: m,
        lat: {{ $event->latitude }},
        lng: {{ $event->longitude }},
        title: '{{ addslashes($event->title) }}',
        location: '{{ addslashes($event->location ?? '') }}',
        date: '{{ $event->starts_at->format('M d, Y h:i A') }}'
    };
})();
@endif
@endforeach

// ── Show event on map ─────────────────────────────────
function showEventOnMap(lat, lng, title, location, date) {
    currentEventLat = lat;
    currentEventLng = lng;

    if (eventMarker) map.removeLayer(eventMarker);
    eventMarker = L.marker([lat, lng], { icon: eventIcon })
        .addTo(map)
        .bindPopup('<strong>' + title + '</strong><br><small>' + (location || '') + '</small>')
        .openPopup();

    // Show info panel
    document.getElementById('mapEventTitle').textContent    = title;
    document.getElementById('mapEventDate').textContent     = date || '';
    document.getElementById('mapEventLocation').textContent = location || '';
    document.getElementById('mapEventInfo').classList.remove('d-none');
    document.getElementById('mapNoLocation').classList.add('d-none');

    // Draw route + fit bounds if we have user location
    if (myLat && myLng) {
        drawRoute(myLat, myLng, lat, lng);
        map.fitBounds(L.latLngBounds([[myLat, myLng], [lat, lng]]), { padding: [50, 50] });
    } else {
        map.setView([lat, lng], 15);
    }
}

// ── Draw dashed route line ────────────────────────────
function drawRoute(fromLat, fromLng, toLat, toLng) {
    if (routeLine) map.removeLayer(routeLine);
    routeLine = L.polyline(
        [[fromLat, fromLng], [toLat, toLng]],
        { color: '#0d6efd', weight: 3, dashArray: '8,10', opacity: 0.85 }
    ).addTo(map);
}

// ── Get distance in km ────────────────────────────────
function getDistance(lat1, lng1, lat2, lng2) {
    var R = 6371;
    var dLat = (lat2 - lat1) * Math.PI / 180;
    var dLng = (lng2 - lng1) * Math.PI / 180;
    var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180) *
            Math.sin(dLng/2) * Math.sin(dLng/2);
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

// ── Auto-locate on page load ──────────────────────────
function initMyLocation() {
    if (!navigator.geolocation) return;

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            myLat = pos.coords.latitude;
            myLng = pos.coords.longitude;

            // Place my location marker
            if (myMarker) map.removeLayer(myMarker);
            myMarker = L.marker([myLat, myLng], { icon: myIcon })
                .addTo(map)
                .bindPopup('<strong><i class="bi bi-person-fill"></i> You are here</strong>')
                .openPopup();

            // Update button
            var btn = document.getElementById('btnMyLocation');
            btn.innerHTML = '<i class="bi bi-crosshair-fill me-1"></i>Located';
            btn.classList.replace('btn-outline-primary', 'btn-primary');

            // Find nearest event with coordinates
            var nearest = null;
            var nearestDist = Infinity;
            Object.values(allEventMarkers).forEach(function(ev) {
                var d = getDistance(myLat, myLng, ev.lat, ev.lng);
                if (d < nearestDist) { nearestDist = d; nearest = ev; }
            });

            if (nearest) {
                // Auto show nearest event + draw route
                showEventOnMap(nearest.lat, nearest.lng, nearest.title, nearest.location, nearest.date);

                // Show distance info
                var distText = nearestDist < 1
                    ? (nearestDist * 1000).toFixed(0) + ' m away'
                    : nearestDist.toFixed(1) + ' km away';

                document.getElementById('mapEventDistance').textContent = '📍 ' + distText + ' from your location';
                document.getElementById('mapEventDistance').classList.remove('d-none');

                // Fit both on map
                map.fitBounds(
                    L.latLngBounds([[myLat, myLng], [nearest.lat, nearest.lng]]),
                    { padding: [50, 50] }
                );
            } else {
                // No events with coords — just show user location
                map.setView([myLat, myLng], 14);
            }
        },
        function() {
            // Permission denied or error — just show default view
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

// Run on load
initMyLocation();

// ── My Location button (manual re-trigger) ────────────
document.getElementById('btnMyLocation').addEventListener('click', function() {
    if (myLat && myLng) {
        // Already located — just center on user
        map.setView([myLat, myLng], 14);
        if (myMarker) myMarker.openPopup();
        return;
    }
    var btn = this;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Locating...';
    btn.disabled = true;

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            myLat = pos.coords.latitude;
            myLng = pos.coords.longitude;
            btn.innerHTML = '<i class="bi bi-crosshair-fill me-1"></i>Located';
            btn.classList.replace('btn-outline-primary', 'btn-primary');
            btn.disabled = false;
            initMyLocation();
        },
        function() {
            btn.innerHTML = '<i class="bi bi-crosshair me-1"></i>My Location';
            btn.disabled = false;
            Swal.fire({ toast:true, position:'top-end', icon:'error', title:'Could not get location. Please allow location access.', showConfirmButton:false, timer:3500 });
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
});

// ── Get Directions (opens Google Maps) ───────────────
document.getElementById('btnDirections').addEventListener('click', function() {
    if (!currentEventLat || !currentEventLng) return;
    var url;
    if (myLat && myLng) {
        url = 'https://www.google.com/maps/dir/' + myLat + ',' + myLng + '/' + currentEventLat + ',' + currentEventLng;
    } else {
        url = 'https://www.google.com/maps/search/?api=1&query=' + currentEventLat + ',' + currentEventLng;
    }
    window.open(url, '_blank');
});

// ── View on map buttons ───────────────────────────────
document.querySelectorAll('.btn-view-map').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        var lat   = parseFloat(btn.dataset.lat);
        var lng   = parseFloat(btn.dataset.lng);
        var title = btn.dataset.title;
        var loc   = btn.dataset.location;
        var date  = btn.dataset.date || '';
        if (!lat || !lng) return;
        showEventOnMap(lat, lng, title, loc, date);
        document.getElementById('eventMapWrapper').scrollIntoView({ behavior:'smooth', block:'start' });
    });
});

</script>
@endsection
