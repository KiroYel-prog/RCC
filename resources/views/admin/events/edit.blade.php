@extends('layouts.app')
@section('title', 'Edit Event')
@section('page-title', 'Edit Event')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
#eventMap { position:relative; }
.leaflet-container { border-radius:8px; font-family:inherit; }
.leaflet-tile-pane { z-index:1; }
</style>
@endpush

@section('content')
<div class="row g-4">

    {{-- Event Details --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar-event me-1"></i> Event Details</h6>
                <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Event Title</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $event->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $event->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Location</label>
                        <div class="input-group mb-2">
                            <input type="text" name="location" id="locationInput" class="form-control"
                                   value="{{ old('location', $event->location) }}" placeholder="Type to search or click on map">
                            <button type="button" class="btn btn-outline-secondary" id="btnSearchLocation">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                        <input type="hidden" name="latitude"  id="latInput"  value="{{ old('latitude', $event->latitude) }}">
                        <input type="hidden" name="longitude" id="lngInput"  value="{{ old('longitude', $event->longitude) }}">
                        <div id="eventMap" style="height:260px;width:100%;border-radius:8px;border:1px solid #dee2e6;position:relative;z-index:0;"></div>
                        <div class="form-text"><i class="bi bi-info-circle me-1"></i>Search or click on the map to set the venue.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Start Date & Time</label>
                            <input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">End Date & Time</label>
                            <input type="datetime-local" name="ends_at" class="form-control" value="{{ old('ends_at', $event->ends_at->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ $event->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-2"><i class="bi bi-person-badge me-1"></i>Facilitators</h6>
                    <p class="text-muted small mb-3">You can add one or more facilitators. All of them will appear on the certificate.</p>

                    {{-- Selected facilitators list --}}
                    {{-- Use checkboxes — more reliable than hidden inputs --}}
                    <div id="selectedFacilitators" class="mb-3">
                        @forelse($event->facilitators as $f)
                        <div class="facilitator-row d-flex align-items-center gap-2 mb-2 p-2 border rounded bg-light" data-id="{{ $f->id }}">
                            <input type="checkbox" name="facilitator_ids[]" value="{{ $f->id }}"
                                   checked style="display:none;" class="fac-checkbox">
                            @if($f->esign_data)
                                <img src="{{ $f->esign_data }}" style="height:40px;max-width:80px;object-fit:contain;" class="border rounded bg-white p-1">
                            @elseif($f->esign)
                                <img src="{{ route('storage.file', $f->esign) }}" style="height:40px;max-width:80px;object-fit:contain;" class="border rounded bg-white p-1">
                            @else
                                <div class="border rounded bg-white d-flex align-items-center justify-content-center" style="width:80px;height:40px;">
                                    <i class="bi bi-pen text-muted"></i>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $f->name }}</div>
                                <div class="text-muted" style="font-size:11px;">{{ $f->title ?? '' }}</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-facilitator">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                        @empty
                        <div id="noFacilitatorMsg" class="text-muted small fst-italic mb-2">No facilitators yet.</div>
                        @endforelse
                    </div>

                    {{-- Add facilitator dropdown --}}
                    <div class="d-flex gap-2">
                        <select id="facilitatorDropdown" class="form-select form-select-sm">
                            <option value="">— Select a facilitator —</option>
                            @foreach($facilitators as $f)
                            <option value="{{ $f->id }}"
                                    data-name="{{ $f->name }}"
                                    data-title="{{ $f->title ?? '' }}"
                                    data-esign="{{ $f->esign_data ?? ($f->esign ? route('storage.file', $f->esign) : '') }}">
                                {{ $f->name }}{{ $f->title ? ' — '.$f->title : '' }}
                            </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-dark" id="btnAddFacilitator" style="white-space:nowrap;">
                            <i class="bi bi-plus me-1"></i>Add
                        </button>
                    </div>
                    <div class="form-text mb-3">
                        Not in the list? <a href="{{ route('admin.facilitators.index') }}" target="_blank">Add a new facilitator</a>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark"><i class="bi bi-save me-1"></i>Update Event</button>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Certificate Template Upload --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-1"><i class="bi bi-image me-1"></i> Certificate Template / Layout</h6>
                <p class="text-muted small mb-3">Upload the certificate background image. The member name and event details will be automatically placed on top of it.</p>

                {{-- Preview ng current template --}}
                <div class="mb-3">
                    @if($event->certificate_template_data || $event->certificate_template)
                        <div class="position-relative border rounded overflow-hidden" style="height:200px;background:#f8f9fa;">
                            @if($event->certificate_template_data)
                            <img src="{{ $event->certificate_template_data }}"
                                 class="w-100 h-100" style="object-fit:cover;" alt="Certificate Template">
                            @else
                            <img src="{{ route('storage.file', $event->certificate_template) }}"
                                 class="w-100 h-100" style="object-fit:cover;" alt="Certificate Template">
                            @endif
                            <div class="position-absolute bottom-0 start-0 end-0 p-2 text-center"
                                 style="background:rgba(0,0,0,0.5);">
                                <span class="text-white small"><i class="bi bi-check-circle-fill text-success me-1"></i>Template uploaded</span>
                            </div>
                        </div>
                        <div class="mt-2 d-flex gap-2">
                            <a href="{{ route('storage.file', $event->certificate_template) }}" target="_blank"
                               class="btn btn-sm btn-outline-secondary w-100">
                                <i class="bi bi-eye me-1"></i>View Full Size
                            </a>
                        </div>
                    @else
                        <div class="border rounded d-flex flex-column align-items-center justify-content-center text-muted"
                             style="height:200px; border-style:dashed !important; background:#f8f9fa;">
                            <i class="bi bi-image fs-1 mb-2"></i>
                            <span class="small">No template uploaded</span>
                        </div>
                    @endif
                </div>

                {{-- Upload Form --}}
                <form method="POST" action="{{ route('admin.events.upload-template', $event) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            {{ $event->certificate_template ? 'Replace Template' : 'Upload Template' }}
                            <span class="text-muted fw-normal">(JPG / PNG, max 5MB)</span>
                        </label>
                        <input type="file" name="template"
                               class="form-control @error('template') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg"
                               id="templateInput" required>
                        @error('template')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Live preview before upload --}}
                    <div id="previewBox" class="mb-3 d-none">
                        <label class="form-label small fw-semibold">Preview:</label>
                        <div class="border rounded overflow-hidden" style="height:160px;">
                            <img id="previewImg" src="" class="w-100 h-100" style="object-fit:cover;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-upload me-1"></i>
                        {{ $event->certificate_template ? 'Replace Template' : 'Upload Template' }}
                    </button>
                </form>

                @if($event->certificate_template)
                <hr>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('admin.certificate-layout.edit', $event) }}" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-pencil-square me-1"></i>Edit Certificate Layout
                    </a>
                    <a href="{{ route('admin.attendance.index', $event) }}" class="btn btn-success btn-sm w-100">
                        <i class="bi bi-people me-1"></i>Attendance & Generate Certificates
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── Map Setup ─────────────────────────────────────────
var defaultLat = 14.5995, defaultLng = 120.9842;
var initLat = parseFloat(document.getElementById('latInput').value) || defaultLat;
var initLng = parseFloat(document.getElementById('lngInput').value) || defaultLng;
var hasCoords = !!parseFloat(document.getElementById('latInput').value);

var map = L.map('eventMap').setView([initLat, initLng], hasCoords ? 16 : 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(map);

// Fix map rendering inside flex/card containers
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

if (hasCoords) placeMarker(initLat, initLng, document.getElementById('locationInput').value);

map.on('click', function(e) {
    placeMarker(e.latlng.lat, e.latlng.lng);
    reverseGeocode(e.latlng.lat, e.latlng.lng);
});

function reverseGeocode(lat, lng) {
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.display_name) document.getElementById('locationInput').value = data.display_name;
        }).catch(function() {});
}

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

document.getElementById('templateInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        var img = new Image();
        img.onload = function() {
            // Convert to JPEG for DomPDF compatibility
            var canvas = document.createElement('canvas');
            canvas.width = img.width;
            canvas.height = img.height;
            var ctx = canvas.getContext('2d');
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0);
            var jpegData = canvas.toDataURL('image/jpeg', 0.92);
            document.getElementById('previewImg').src = jpegData;
            document.getElementById('previewBox').classList.remove('d-none');
            // Store JPEG base64 for upload
            var hidden = document.getElementById('templateBase64');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'template_base64';
                hidden.id = 'templateBase64';
                document.getElementById('templateInput').parentNode.appendChild(hidden);
            }
            hidden.value = jpegData;
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
});

// Track added facilitator IDs to avoid duplicates
var addedIds = new Set();
document.querySelectorAll('.facilitator-row').forEach(function(row) {
    if (row.dataset.id) addedIds.add(row.dataset.id);
});

document.getElementById('btnAddFacilitator').addEventListener('click', function() {
    var sel  = document.getElementById('facilitatorDropdown');
    var opt  = sel.options[sel.selectedIndex];
    var id   = sel.value;
    if (!id) return;
    if (addedIds.has(id)) {
        alert('This facilitator is already added.');
        return;
    }
    addedIds.add(id);

    var name   = opt.dataset.name;
    var title  = opt.dataset.title;
    var esign  = opt.dataset.esign;

    var noMsg = document.getElementById('noFacilitatorMsg');
    if (noMsg) noMsg.remove();

    var esignHtml = esign
        ? '<img src="' + esign + '" style="height:40px;max-width:80px;object-fit:contain;" class="border rounded bg-white p-1">'
        : '<div class="border rounded bg-white d-flex align-items-center justify-content-center" style="width:80px;height:40px;"><i class="bi bi-pen text-muted"></i></div>';

    var row = document.createElement('div');
    row.className = 'facilitator-row d-flex align-items-center gap-2 mb-2 p-2 border rounded bg-light';
    row.dataset.id = id;
    row.innerHTML =
        '<input type="checkbox" name="facilitator_ids[]" value="' + id + '" checked style="display:none;" class="fac-checkbox">' +
        esignHtml +
        '<div class="flex-grow-1">' +
            '<div class="fw-semibold small">' + name + '</div>' +
            '<div class="text-muted" style="font-size:11px;">' + title + '</div>' +
        '</div>' +
        '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-facilitator"><i class="bi bi-x"></i></button>';

    document.getElementById('selectedFacilitators').appendChild(row);
    row.querySelector('.btn-remove-facilitator').addEventListener('click', function() {
        addedIds.delete(id);
        row.remove();
    });

    sel.value = '';
});

// Remove existing rows
document.querySelectorAll('.btn-remove-facilitator').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var row = btn.closest('.facilitator-row');
        var chk = row.querySelector('.fac-checkbox');
        if (chk) { chk.checked = false; }
        addedIds.delete(row.dataset.id);
        row.remove();
    });
});
</script>
@endsection
