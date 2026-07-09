@extends('layouts.app')
@section('title', 'Create Event')
@section('page-title', 'Create Event')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
#eventMap { position:relative; }
.leaflet-container { border-radius:8px; font-family:inherit; }
.leaflet-tile-pane { z-index:1; }
</style>
@endpush

@section('content')
<div class="card" style="max-width:750px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Event Title</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Location</label>
                <div class="input-group mb-2">
                    <input type="text" name="location" id="locationInput" class="form-control"
                           value="{{ old('location') }}" placeholder="Type to search or click on map">
                    <button type="button" class="btn btn-outline-secondary" id="btnSearchLocation">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <input type="hidden" name="latitude"  id="latInput"  value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="lngInput"  value="{{ old('longitude') }}">
                <div id="eventMap" style="height:280px;width:100%;border-radius:8px;border:1px solid #dee2e6;position:relative;z-index:0;"></div>
                <div class="form-text"><i class="bi bi-info-circle me-1"></i>Search for a location or click on the map to set the venue.</div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Start Date & Time</label>
                    <input type="datetime-local" name="starts_at" class="form-control @error('starts_at') is-invalid @enderror" value="{{ old('starts_at') }}" required>
                    @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">End Date & Time</label>
                    <input type="datetime-local" name="ends_at" class="form-control @error('ends_at') is-invalid @enderror" value="{{ old('ends_at') }}" required>
                    @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <hr>
            <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-1"></i>Facilitator</h6>

            {{-- Select from existing --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Facilitator</label>
                <select name="facilitator_id" id="facilitatorSelect" class="form-select">
                    <option value="">— Manual input (not from the list) —</option>
                    @foreach($facilitators as $f)
                    <option value="{{ $f->id }}"
                            data-name="{{ $f->name }}"
                            data-title="{{ $f->title }}"
                            data-esign="{{ $f->esign ? route('storage.file', $f->esign) : '' }}"
                            {{ old('facilitator_id') == $f->id ? 'selected' : '' }}>
                        {{ $f->name }}{{ $f->title ? ' — ' . $f->title : '' }}
                    </option>
                    @endforeach
                </select>
                <div class="form-text">Or fill in manually below.</div>
            </div>

            {{-- E-sign preview from selected facilitator --}}
            <div id="selectedEsignBox" class="mb-3 d-none">
                <label class="form-label small fw-semibold text-success">
                    <i class="bi bi-check-circle me-1"></i>E-Signature from list:
                </label>
                <div class="border rounded p-2 bg-light d-inline-block">
                    <img id="selectedEsignImg" src="" style="max-height:70px;" alt="E-Sign">
                </div>
            </div>

            <div id="manualFacilitatorBox">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Manual: Facilitator Name</label>
                    <input type="text" name="facilitator_name" class="form-control"
                           value="{{ old('facilitator_name') }}" placeholder="e.g. Juan Dela Cruz"
                           id="manualName">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Manual: E-Signature
                        <span class="text-muted fw-normal small">(PNG/JPG, max 2MB)</span>
                    </label>
                    <input type="file" name="facilitator_esign" class="form-control"
                           accept="image/png,image/jpeg,image/jpg" id="esignInput">
                    <div id="esignPreview" class="mt-2 d-none">
                        <div class="border rounded p-2 bg-light d-inline-block">
                            <img id="esignImg" src="" style="max-height:70px;" alt="Preview">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-dark"><i class="bi bi-plus me-1"></i>Create Event</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── Map Setup ─────────────────────────────────────────
var defaultLat = 14.5995, defaultLng = 120.9842; // Manila default
var initLat = parseFloat(document.getElementById('latInput').value) || defaultLat;
var initLng = parseFloat(document.getElementById('lngInput').value) || defaultLng;

var map = L.map('eventMap').setView([initLat, initLng], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(map);

// Fix map rendering inside hidden/flex containers
setTimeout(function() { map.invalidateSize(); }, 300);

var marker = null;

function placeMarker(lat, lng, label) {
    if (marker) map.removeLayer(marker);
    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
    if (label) marker.bindPopup(label).openPopup();
    document.getElementById('latInput').value = lat.toFixed(7);
    document.getElementById('lngInput').value = lng.toFixed(7);

    marker.on('dragend', function(e) {
        var pos = e.target.getLatLng();
        document.getElementById('latInput').value = pos.lat.toFixed(7);
        document.getElementById('lngInput').value = pos.lng.toFixed(7);
        reverseGeocode(pos.lat, pos.lng);
    });
}

// Place marker if lat/lng already set
if (parseFloat(document.getElementById('latInput').value)) {
    placeMarker(initLat, initLng, document.getElementById('locationInput').value);
}

// Click on map to place marker
map.on('click', function(e) {
    placeMarker(e.latlng.lat, e.latlng.lng);
    reverseGeocode(e.latlng.lat, e.latlng.lng);
});

// Reverse geocode to fill location input
function reverseGeocode(lat, lng) {
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.display_name) {
                document.getElementById('locationInput').value = data.display_name;
            }
        }).catch(function() {});
}

// Search location
function searchLocation() {
    var q = document.getElementById('locationInput').value.trim();
    if (!q) return;
    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q) + '&limit=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.length > 0) {
                var lat = parseFloat(data[0].lat);
                var lng = parseFloat(data[0].lon);
                map.setView([lat, lng], 16);
                placeMarker(lat, lng, data[0].display_name);
                document.getElementById('locationInput').value = data[0].display_name;
            } else {
                Swal.fire({ toast:true, position:'top-end', icon:'warning', title:'Location not found.', showConfirmButton:false, timer:2500 });
            }
        }).catch(function() {});
}

document.getElementById('btnSearchLocation').addEventListener('click', searchLocation);
document.getElementById('locationInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); searchLocation(); }
});

// Facilitator dropdown
document.getElementById('facilitatorSelect').addEventListener('change', function() {
    var opt = this.options[this.selectedIndex];
    var esignUrl = opt.dataset.esign;
    var name     = opt.dataset.name;

    if (this.value) {
        // Show esign from DB
        if (esignUrl) {
            document.getElementById('selectedEsignImg').src = esignUrl;
            document.getElementById('selectedEsignBox').classList.remove('d-none');
        } else {
            document.getElementById('selectedEsignBox').classList.add('d-none');
        }
        // Auto-fill manual name (disabled)
        document.getElementById('manualFacilitatorBox').style.opacity = '0.4';
        document.getElementById('manualFacilitatorBox').style.pointerEvents = 'none';
    } else {
        document.getElementById('selectedEsignBox').classList.add('d-none');
        document.getElementById('manualFacilitatorBox').style.opacity = '1';
        document.getElementById('manualFacilitatorBox').style.pointerEvents = 'auto';
    }
});

// Manual esign preview
document.getElementById('esignInput').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function(ev) {
        document.getElementById('esignImg').src = ev.target.result;
        document.getElementById('esignPreview').classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endsection
