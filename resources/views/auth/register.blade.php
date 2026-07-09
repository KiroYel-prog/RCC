<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Philippine Red Cross</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F0F2F5; margin: 0; padding: 0; }

        .reg-header {
            background: linear-gradient(135deg, #CC0000, #8B0000);
            padding: 20px 0;
            text-align: center;
            color: white;
        }
        .reg-header .cross-icon {
            width: 48px; height: 48px;
            background: white;
            border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 10px;
        }
        .reg-header h1 { font-size: 22px; font-weight: 800; margin: 0; }
        .reg-header p  { font-size: 13px; opacity: 0.8; margin: 4px 0 0; }

        .reg-container { max-width: 860px; margin: 32px auto; padding: 0 16px 40px; }

        .reg-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .reg-card-header {
            background: #FFF5F5;
            border-bottom: 1px solid #FFE0E0;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reg-card-header .step-num {
            width: 28px; height: 28px;
            background: #CC0000;
            color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .reg-card-header h6 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #CC0000;
        }

        .reg-card-body { padding: 24px; }

        .form-label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 5px; }
        .form-label .req { color: #CC0000; }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #E8E8E8;
            padding: 10px 14px;
            font-size: 14px;
            transition: all .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #CC0000;
            box-shadow: 0 0 0 3px rgba(204,0,0,0.1);
        }
        .form-control.is-invalid { border-color: #EF4444; }
        .invalid-feedback { font-size: 12px; color: #EF4444; }

        /* OAuth buttons */
        .oauth-btn {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            width: 100%; padding: 11px 16px;
            border-radius: 10px;
            font-size: 14px; font-weight: 600;
            text-decoration: none;
            transition: all .2s;
            border: 1.5px solid #E8E8E8;
            color: #333;
            background: white;
        }
        .oauth-btn:hover { background: #F8F8F8; color: #333; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .oauth-btn img { width: 20px; height: 20px; }

        .divider-text {
            text-align: center; color: #CCC; font-size: 12px; margin: 16px 0;
            position: relative;
        }
        .divider-text::before, .divider-text::after {
            content: ''; position: absolute; top: 50%; width: 44%; height: 1px; background: #E8E8E8;
        }
        .divider-text::before { left: 0; }
        .divider-text::after  { right: 0; }

        /* Map */
        #addressMap {
            height: 260px; width: 100%;
            border-radius: 10px;
            border: 1.5px solid #E8E8E8;
            position: relative; z-index: 0;
        }

        /* Submit button */
        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, #CC0000, #990000);
            color: white; border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px; font-weight: 700;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(204,0,0,0.35);
        }

        /* Password strength */
        .pw-strength { height: 4px; border-radius: 2px; margin-top: 6px; transition: all .3s; }
        .pw-label { font-size: 11px; margin-top: 3px; }
    </style>
</head>
<body>

{{-- Header --}}
<div class="reg-header">
    <div class="cross-icon">
        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
            <rect x="11" y="1" width="10" height="30" rx="3" fill="#CC0000"/>
            <rect x="1" y="11" width="30" height="10" rx="3" fill="#CC0000"/>
        </svg>
    </div>
    <h1>Philippine Red Cross</h1>
    <p>Member Registration</p>
</div>

<div class="reg-container">

    {{-- OAuth --}}
    <div class="reg-card">
        <div class="reg-card-body">
            <p class="text-center text-muted small mb-3">Quick registration using your social account</p>
            <div class="row g-3">
                <div class="col-12">
                    @if(config('services.google.client_id') && config('services.google.client_id') !== 'your-google-client-id')
                    <a href="{{ route('social.redirect', 'google') }}" class="oauth-btn">
                    @else
                    <a href="#" class="oauth-btn" onclick="event.preventDefault(); Swal.fire({icon:'info',title:'Google Login',text:'Google OAuth is not yet configured. Please register manually.',confirmButtonColor:'#CC0000'})">
                    @endif
                        <svg width="20" height="20" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                        Continue with Google
                    </a>
                </div>
            </div>
            <div class="divider-text">or register manually</div>
        </div>
    </div>

    <form method="POST" action="{{ route('register.post') }}" id="registerForm" novalidate>
        @csrf

        {{-- Step 1: Personal Info --}}
        <div class="reg-card">
            <div class="reg-card-header">
                <div class="step-num">1</div>
                <h6>Personal Information</h6>
            </div>
            <div class="reg-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">First Name <span class="req">*</span></label>
                        <input type="text" name="first_name"
                               class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name') }}" placeholder="Juan" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Middle Name <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="middle_name"
                               class="form-control @error('middle_name') is-invalid @enderror"
                               value="{{ old('middle_name') }}" placeholder="Santos">
                        @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Last Name <span class="req">*</span></label>
                        <input type="text" name="last_name"
                               class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name') }}" placeholder="Dela Cruz" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Birthdate <span class="req">*</span></label>
                        <input type="date" name="birthdate"
                               class="form-control @error('birthdate') is-invalid @enderror"
                               value="{{ old('birthdate') }}" required max="{{ date('Y-m-d') }}">
                        @error('birthdate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender <span class="req">*</span></label>
                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select gender</option>
                            <option value="male"   {{ old('gender')==='male'?'selected':'' }}>Male</option>
                            <option value="female" {{ old('gender')==='female'?'selected':'' }}>Female</option>
                            <option value="other"  {{ old('gender')==='other'?'selected':'' }}>Other</option>
                        </select>
                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone Number <span class="req">*</span></label>
                        <input type="text" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" placeholder="+63 9XX XXX XXXX" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Step 2: Address + Map --}}
        <div class="reg-card">
            <div class="reg-card-header">
                <div class="step-num">2</div>
                <h6>Home Address</h6>
            </div>
            <div class="reg-card-body">
                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label class="form-label">Street Address <span class="req">*</span></label>
                        <input type="text" name="address" id="addressInput"
                               class="form-control @error('address') is-invalid @enderror"
                               value="{{ old('address') }}" placeholder="House No., Street, Barangay" required>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City / Municipality <span class="req">*</span></label>
                        <input type="text" name="city" id="cityInput"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}" placeholder="Manila" required>
                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Province <span class="req">*</span></label>
                        <input type="text" name="province" id="provinceInput"
                               class="form-control @error('province') is-invalid @enderror"
                               value="{{ old('province') }}" placeholder="Metro Manila" required>
                        @error('province')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ZIP Code</label>
                        <input type="text" name="zip_code"
                               class="form-control @error('zip_code') is-invalid @enderror"
                               value="{{ old('zip_code') }}" placeholder="1000">
                        @error('zip_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Map --}}
                <label class="form-label">
                    <i class="bi bi-geo-alt me-1" style="color:#CC0000;"></i>
                    Pin Your Location on Map
                    <span class="text-muted fw-normal small">(click on map or search)</span>
                </label>
                <div class="input-group mb-2">
                    <input type="text" id="mapSearchInput" class="form-control"
                           placeholder="Search your address on map...">
                    <button type="button" class="btn btn-outline-secondary" id="btnMapSearch">
                        <i class="bi bi-search"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="btnMyAddrLocation" title="Use my current location">
                        <i class="bi bi-crosshair"></i>
                    </button>
                </div>
                <div id="addressMap"></div>
                <input type="hidden" name="address_lat" id="addrLat" value="{{ old('address_lat') }}">
                <input type="hidden" name="address_lng" id="addrLng" value="{{ old('address_lng') }}">
                <div class="form-text mt-1">
                    <i class="bi bi-info-circle me-1"></i>
                    Click on the map to pin your exact location, or use the crosshair button to auto-detect.
                </div>
            </div>
        </div>

        {{-- Step 3: Account --}}
        <div class="reg-card">
            <div class="reg-card-header">
                <div class="step-num">3</div>
                <h6>Account Credentials</h6>
            </div>
            <div class="reg-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Email Address <span class="req">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="juan@example.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="req">*</span></label>
                        <input type="password" name="password" id="passwordInput"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 characters" required>
                        <div class="pw-strength bg-secondary" id="pwStrengthBar" style="width:0%;"></div>
                        <div class="pw-label text-muted" id="pwStrengthLabel"></div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password <span class="req">*</span></label>
                        <input type="password" name="password_confirmation" id="passwordConfirm"
                               class="form-control" placeholder="Repeat password" required>
                        <div class="pw-label" id="pwMatchLabel"></div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-register">
            <i class="bi bi-person-check me-2"></i>Create My Account
        </button>

        <p class="text-center mt-3" style="font-size:13px;color:#888;">
            Already have an account?
            <a href="{{ route('login') }}" style="color:#CC0000;font-weight:600;text-decoration:none;">Sign in here</a>
        </p>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── Address Map ───────────────────────────────────────
var initLat = parseFloat(document.getElementById('addrLat').value) || 14.5995;
var initLng = parseFloat(document.getElementById('addrLng').value) || 120.9842;
var hasPin  = !!parseFloat(document.getElementById('addrLat').value);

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

function placeAddrMarker(lat, lng, label) {
    if (addrMarker) addrMap.removeLayer(addrMarker);
    addrMarker = L.marker([lat, lng], { icon: pinIcon, draggable: true })
        .addTo(addrMap)
        .bindPopup(label || 'Your location').openPopup();
    document.getElementById('addrLat').value = lat.toFixed(7);
    document.getElementById('addrLng').value = lng.toFixed(7);

    addrMarker.on('dragend', function(e) {
        var pos = e.target.getLatLng();
        document.getElementById('addrLat').value = pos.lat.toFixed(7);
        document.getElementById('addrLng').value = pos.lng.toFixed(7);
        reverseGeocode(pos.lat, pos.lng);
    });
}

if (hasPin) placeAddrMarker(initLat, initLng, 'Your location');

addrMap.on('click', function(e) {
    placeAddrMarker(e.latlng.lat, e.latlng.lng);
    reverseGeocode(e.latlng.lat, e.latlng.lng);
});

function reverseGeocode(lat, lng) {
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (!data || !data.address) return;
            var a = data.address;
            if (a.road || a.suburb)
                document.getElementById('addressInput').value = [a.house_number, a.road, a.suburb].filter(Boolean).join(', ');
            if (a.city || a.town || a.municipality)
                document.getElementById('cityInput').value = a.city || a.town || a.municipality || '';
            if (a.state || a.province)
                document.getElementById('provinceInput').value = a.state || a.province || '';
        }).catch(function() {});
}

function searchAddress() {
    var q = document.getElementById('mapSearchInput').value.trim();
    if (!q) return;
    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q) + '&limit=1&countrycodes=ph')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.length > 0) {
                var lat = parseFloat(data[0].lat);
                var lng = parseFloat(data[0].lon);
                addrMap.setView([lat, lng], 17);
                placeAddrMarker(lat, lng, data[0].display_name);
                reverseGeocode(lat, lng);
            } else {
                alert('Location not found. Try a more specific address.');
            }
        });
}

document.getElementById('btnMapSearch').addEventListener('click', searchAddress);
document.getElementById('mapSearchInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); searchAddress(); }
});

document.getElementById('btnMyAddrLocation').addEventListener('click', function() {
    if (!navigator.geolocation) return;
    var btn = this;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    btn.disabled = true;
    navigator.geolocation.getCurrentPosition(function(pos) {
        var lat = pos.coords.latitude, lng = pos.coords.longitude;
        addrMap.setView([lat, lng], 17);
        placeAddrMarker(lat, lng, 'Your current location');
        reverseGeocode(lat, lng);
        btn.innerHTML = '<i class="bi bi-crosshair"></i>';
        btn.disabled = false;
    }, function() {
        btn.innerHTML = '<i class="bi bi-crosshair"></i>';
        btn.disabled = false;
    }, { enableHighAccuracy: true });
});

// ── Password Strength ─────────────────────────────────
document.getElementById('passwordInput').addEventListener('input', function() {
    var pw  = this.value;
    var bar = document.getElementById('pwStrengthBar');
    var lbl = document.getElementById('pwStrengthLabel');
    var score = 0;
    if (pw.length >= 8)  score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;

    var colors = ['#EF4444','#F97316','#EAB308','#22C55E'];
    var labels = ['Weak','Fair','Good','Strong'];
    var widths = ['25%','50%','75%','100%'];

    if (pw.length === 0) { bar.style.width='0'; lbl.textContent=''; return; }
    bar.style.background = colors[score-1] || '#EF4444';
    bar.style.width = widths[score-1] || '25%';
    lbl.textContent = labels[score-1] || 'Weak';
    lbl.style.color = colors[score-1] || '#EF4444';
});

// ── Password Match ────────────────────────────────────
document.getElementById('passwordConfirm').addEventListener('input', function() {
    var pw1 = document.getElementById('passwordInput').value;
    var lbl = document.getElementById('pwMatchLabel');
    if (this.value === '') { lbl.textContent = ''; return; }
    if (this.value === pw1) {
        lbl.textContent = '✓ Passwords match';
        lbl.style.color = '#22C55E';
        this.style.borderColor = '#22C55E';
    } else {
        lbl.textContent = '✗ Passwords do not match';
        lbl.style.color = '#EF4444';
        this.style.borderColor = '#EF4444';
    }
});

// ── Client-side validation ────────────────────────────
document.getElementById('registerForm').addEventListener('submit', function(e) {
    var pw1 = document.getElementById('passwordInput').value;
    var pw2 = document.getElementById('passwordConfirm').value;
    if (pw1 !== pw2) {
        e.preventDefault();
        document.getElementById('passwordConfirm').focus();
        alert('Passwords do not match.');
        return;
    }
    if (!document.getElementById('addrLat').value) {
        var ok = confirm('You have not pinned your location on the map. Continue anyway?');
        if (!ok) { e.preventDefault(); }
    }
});
</script>
</body>
</html>
