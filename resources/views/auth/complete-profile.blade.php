<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Profile — Philippine Red Cross</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F0F2F5; margin: 0; padding: 0; }

        .cp-header {
            background: linear-gradient(135deg, #CC0000, #8B0000);
            padding: 20px 0 16px;
            text-align: center;
            color: white;
        }
        .cp-header .cross-icon {
            width: 44px; height: 44px; background: white; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center; margin-bottom: 8px;
        }
        .cp-header h1 { font-size: 20px; font-weight: 800; margin: 0; }
        .cp-header p  { font-size: 13px; opacity: 0.8; margin: 4px 0 0; }

        /* Google user info banner */
        .oauth-banner {
            background: white;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }
        .oauth-avatar {
            width: 52px; height: 52px; border-radius: 50%;
            object-fit: cover; border: 2px solid #E8E8E8;
            flex-shrink: 0;
        }
        .oauth-avatar-placeholder {
            width: 52px; height: 52px; border-radius: 50%;
            background: #CC0000; color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; font-weight: 700; flex-shrink: 0;
        }

        .cp-container { max-width: 780px; margin: 28px auto; padding: 0 16px 40px; }

        .cp-card {
            background: white; border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            overflow: hidden; margin-bottom: 18px;
        }
        .cp-card-header {
            background: #FFF5F5; border-bottom: 1px solid #FFE0E0;
            padding: 14px 22px;
            display: flex; align-items: center; gap: 10px;
        }
        .cp-card-header .step-num {
            width: 26px; height: 26px; background: #CC0000; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; flex-shrink: 0;
        }
        .cp-card-header h6 { margin: 0; font-size: 14px; font-weight: 700; color: #CC0000; }
        .cp-card-body { padding: 22px; }

        .form-label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 5px; }
        .form-label .req { color: #CC0000; }
        .form-control, .form-select {
            border-radius: 10px; border: 1.5px solid #E8E8E8;
            padding: 10px 14px; font-size: 14px; transition: all .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #CC0000; box-shadow: 0 0 0 3px rgba(204,0,0,0.1);
        }
        .form-control.is-invalid { border-color: #EF4444; }
        .invalid-feedback { font-size: 12px; color: #EF4444; }

        #addressMap {
            height: 250px; width: 100%; border-radius: 10px;
            border: 1.5px solid #E8E8E8; position: relative; z-index: 0;
        }

        .btn-complete {
            width: 100%; background: linear-gradient(135deg, #CC0000, #990000);
            color: white; border: none; border-radius: 12px;
            padding: 14px; font-size: 15px; font-weight: 700;
            cursor: pointer; transition: all .2s;
        }
        .btn-complete:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(204,0,0,0.35); }

        .progress-bar-rc { height: 4px; background: #CC0000; border-radius: 2px; }
    </style>
</head>
<body>

<div class="cp-header">
    <div class="cross-icon">
        <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
            <rect x="11" y="1" width="10" height="30" rx="3" fill="#CC0000"/>
            <rect x="1" y="11" width="30" height="10" rx="3" fill="#CC0000"/>
        </svg>
    </div>
    <h1>Complete Your Profile</h1>
    <p>Just a few more details to get you started</p>
</div>

<div class="cp-container">

    {{-- OAuth User Banner --}}
    <div class="oauth-banner">
        @if($user->avatar)
            <img src="{{ $user->avatar }}" class="oauth-avatar" alt="Avatar">
        @else
            <div class="oauth-avatar-placeholder">{{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}</div>
        @endif
        <div>
            <div style="font-weight:700;font-size:15px;">{{ $user->name }}</div>
            <div style="color:#888;font-size:13px;">{{ $user->email }}</div>
            <div style="margin-top:4px;">
                @if($user->oauth_provider === 'google')
                    <span style="background:#FFF0F0;color:#CC0000;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                        <i class="bi bi-google me-1"></i>Signed in with Google
                    </span>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.complete.save') }}" id="completeForm">
        @csrf

        {{-- Personal Info --}}
        <div class="cp-card">
            <div class="cp-card-header">
                <div class="step-num">1</div>
                <h6>Personal Information</h6>
            </div>
            <div class="cp-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">First Name <span class="req">*</span></label>
                        <input type="text" name="first_name"
                               class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $user->first_name) }}"
                               placeholder="Juan" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Middle Name <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="middle_name"
                               class="form-control"
                               value="{{ old('middle_name', $user->middle_name) }}"
                               placeholder="Santos">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Last Name <span class="req">*</span></label>
                        <input type="text" name="last_name"
                               class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $user->last_name) }}"
                               placeholder="Dela Cruz" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Birthdate <span class="req">*</span></label>
                        <input type="date" name="birthdate"
                               class="form-control @error('birthdate') is-invalid @enderror"
                               value="{{ old('birthdate', $user->birthdate?->format('Y-m-d')) }}"
                               required max="{{ date('Y-m-d') }}">
                        @error('birthdate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender <span class="req">*</span></label>
                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select gender</option>
                            <option value="male"   {{ old('gender', $user->gender)==='male'?'selected':'' }}>Male</option>
                            <option value="female" {{ old('gender', $user->gender)==='female'?'selected':'' }}>Female</option>
                            <option value="other"  {{ old('gender', $user->gender)==='other'?'selected':'' }}>Other</option>
                        </select>
                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone Number <span class="req">*</span></label>
                        <input type="text" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="+63 9XX XXX XXXX" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Address + Map --}}
        <div class="cp-card">
            <div class="cp-card-header">
                <div class="step-num">2</div>
                <h6>Home Address</h6>
            </div>
            <div class="cp-card-body">
                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label class="form-label">Street Address <span class="req">*</span></label>
                        <input type="text" name="address" id="addressInput"
                               class="form-control @error('address') is-invalid @enderror"
                               value="{{ old('address', $user->address) }}"
                               placeholder="House No., Street, Barangay" required>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City / Municipality <span class="req">*</span></label>
                        <input type="text" name="city" id="cityInput"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city', $user->city) }}"
                               placeholder="Manila" required>
                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Province <span class="req">*</span></label>
                        <input type="text" name="province" id="provinceInput"
                               class="form-control @error('province') is-invalid @enderror"
                               value="{{ old('province', $user->province) }}"
                               placeholder="Metro Manila" required>
                        @error('province')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ZIP Code</label>
                        <input type="text" name="zip_code"
                               class="form-control"
                               value="{{ old('zip_code', $user->zip_code) }}"
                               placeholder="1000">
                    </div>
                </div>

                <label class="form-label">
                    <i class="bi bi-geo-alt me-1" style="color:#CC0000;"></i>
                    Pin Your Location on Map
                </label>
                <div class="input-group mb-2">
                    <input type="text" id="mapSearchInput" class="form-control"
                           placeholder="Search your address...">
                    <button type="button" class="btn btn-outline-secondary" id="btnMapSearch">
                        <i class="bi bi-search"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="btnMyLocation" title="Use my current location">
                        <i class="bi bi-crosshair"></i>
                    </button>
                </div>
                <div id="addressMap"></div>
                <input type="hidden" name="address_lat" id="addrLat" value="{{ old('address_lat', $user->address_lat) }}">
                <input type="hidden" name="address_lng" id="addrLng" value="{{ old('address_lng', $user->address_lng) }}">
                <div class="form-text mt-1">
                    <i class="bi bi-info-circle me-1"></i>Click on the map or use the crosshair to pin your exact location.
                </div>
            </div>
        </div>

        <button type="submit" class="btn-complete">
            <i class="bi bi-check-circle me-2"></i>Save Profile & Continue
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var initLat = parseFloat('{{ $user->address_lat ?? 14.5995 }}') || 14.5995;
var initLng = parseFloat('{{ $user->address_lng ?? 120.9842 }}') || 120.9842;
var hasPin  = {{ $user->address_lat ? 'true' : 'false' }};

var addrMap = L.map('addressMap').setView([initLat, initLng], hasPin ? 16 : 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap', maxZoom: 19
}).addTo(addrMap);
setTimeout(function() { addrMap.invalidateSize(); }, 300);

var addrMarker = null;
var pinIcon = L.divIcon({
    html: '<div style="background:#CC0000;width:16px;height:16px;border-radius:50%;border:3px solid white;box-shadow:0 2px 8px rgba(204,0,0,0.5);"></div>',
    className: '', iconAnchor: [8,8], popupAnchor: [0,-12]
});

function placeMarker(lat, lng, label) {
    if (addrMarker) addrMap.removeLayer(addrMarker);
    addrMarker = L.marker([lat, lng], { icon: pinIcon, draggable: true })
        .addTo(addrMap).bindPopup(label || 'Your location').openPopup();
    document.getElementById('addrLat').value = lat.toFixed(7);
    document.getElementById('addrLng').value = lng.toFixed(7);
    addrMarker.on('dragend', function(e) {
        var p = e.target.getLatLng();
        document.getElementById('addrLat').value = p.lat.toFixed(7);
        document.getElementById('addrLng').value = p.lng.toFixed(7);
        reverseGeocode(p.lat, p.lng);
    });
}

if (hasPin) placeMarker(initLat, initLng, 'Your location');

addrMap.on('click', function(e) {
    placeMarker(e.latlng.lat, e.latlng.lng);
    reverseGeocode(e.latlng.lat, e.latlng.lng);
});

function reverseGeocode(lat, lng) {
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng)
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (!d || !d.address) return;
            var a = d.address;
            if (a.road || a.suburb)
                document.getElementById('addressInput').value = [a.house_number, a.road, a.suburb].filter(Boolean).join(', ');
            if (a.city || a.town || a.municipality)
                document.getElementById('cityInput').value = a.city || a.town || a.municipality || '';
            if (a.state || a.province)
                document.getElementById('provinceInput').value = a.state || a.province || '';
        }).catch(function(){});
}

function searchAddress() {
    var q = document.getElementById('mapSearchInput').value.trim();
    if (!q) return;
    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q) + '&limit=1&countrycodes=ph')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d && d.length > 0) {
                var lat = parseFloat(d[0].lat), lng = parseFloat(d[0].lon);
                addrMap.setView([lat, lng], 17);
                placeMarker(lat, lng, d[0].display_name);
                reverseGeocode(lat, lng);
            } else {
                Swal.fire({ toast:true, position:'top-end', icon:'warning', title:'Location not found.', showConfirmButton:false, timer:2500 });
            }
        });
}

document.getElementById('btnMapSearch').addEventListener('click', searchAddress);
document.getElementById('mapSearchInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); searchAddress(); }
});

document.getElementById('btnMyLocation').addEventListener('click', function() {
    if (!navigator.geolocation) return;
    var btn = this;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    btn.disabled = true;
    navigator.geolocation.getCurrentPosition(function(pos) {
        var lat = pos.coords.latitude, lng = pos.coords.longitude;
        addrMap.setView([lat, lng], 17);
        placeMarker(lat, lng, 'Your current location');
        reverseGeocode(lat, lng);
        btn.innerHTML = '<i class="bi bi-crosshair"></i>';
        btn.disabled = false;
    }, function() {
        btn.innerHTML = '<i class="bi bi-crosshair"></i>';
        btn.disabled = false;
    }, { enableHighAccuracy: true });
});
</script>
</body>
</html>
