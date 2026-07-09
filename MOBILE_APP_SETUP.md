# RCC Mobile App - Complete Setup Guide

## Ginawa Ko

### 1. Laravel API Backend (✅ Complete)

**Installed:**
- Laravel Sanctum para sa API authentication
- Lahat ng API controllers para sa mobile app

**Created API Endpoints:**
- `POST /api/login` - Login with email/password
- `POST /api/register` - Register new member
- `GET /api/dashboard` - Dashboard data (recent events, certs, notifications)
- `GET /api/events` - List upcoming events at my registered events
- `POST /api/events/{id}/register` - Register for event
- `GET /api/certificates` - List all certificates
- `GET /api/certificates/{id}/download` - Download PDF (base64)
- `GET /api/booklet` - Blood donor booklet data
- `POST /api/booklet/upload-medical` - Upload medical record
- `GET /api/profile` - User profile
- `PUT /api/profile` - Update profile
- `PUT /api/profile/password` - Change password

**Files Created:**
```
routes/api.php
app/Http/Controllers/Api/
  ├── AuthController.php
  ├── DashboardController.php
  ├── EventController.php
  ├── CertificateController.php
  ├── BookletController.php
  └── ProfileController.php
```

**Updated:**
- `app/Models/User.php` - Added `HasApiTokens` trait

### 2. Flutter Mobile App (✅ Complete)

**Project Structure:**
```
rcc_mobile/
├── lib/
│   ├── config/
│   │   └── api_config.dart           # API URLs
│   ├── models/
│   │   ├── user.dart                 # User model
│   │   ├── event.dart                # Event & Registration
│   │   └── certificate.dart          # Certificate model
│   ├── screens/
│   │   ├── login_screen.dart         # Login page
│   │   ├── register_screen.dart      # Full registration form
│   │   ├── home_screen.dart          # Bottom navigation
│   │   ├── dashboard_screen.dart     # Dashboard with stats
│   │   ├── events_screen.dart        # Events list & register
│   │   ├── certificates_screen.dart  # Certificates & PDF download
│   │   ├── booklet_screen.dart       # Blood donor booklet
│   │   └── profile_screen.dart       # Profile & logout
│   ├── services/
│   │   └── auth_service.dart         # Auth service with Provider
│   └── main.dart                     # App entry point
├── android/
│   └── app/src/main/AndroidManifest.xml
├── pubspec.yaml
├── analysis_options.yaml
└── README.md
```

**Features Implemented:**
- ✅ Login/Register with form validation
- ✅ Dashboard with stats and recent items
- ✅ Events list (Upcoming vs My Events tabs)
- ✅ Event details with location map link
- ✅ Event registration
- ✅ Certificates list with download
- ✅ PDF viewer para sa certificates
- ✅ Blood donor booklet
- ✅ Medical record upload with form
- ✅ Donation history display
- ✅ Booklet PDF download
- ✅ Profile display
- ✅ Logout functionality

**Packages Used:**
- `http` - API calls
- `provider` - State management
- `shared_preferences` - Token storage
- `intl` - Date formatting
- `syncfusion_flutter_pdfviewer` - PDF viewing
- `file_picker` - File selection
- `url_launcher` - Open maps
- `flutter_datetime_picker_plus` - Date picker

---

## Paano Gamitin

### Step 1: Test ang Laravel API

```bash
# Check kung naka-setup ang Sanctum
cd c:\xampp\htdocs\RCC
php artisan route:list --path=api
```

Dapat makita mo ang lahat ng `/api/` routes.

### Step 2: Install Flutter

1. Download Flutter SDK: https://docs.flutter.dev/get-started/install/windows
2. Extract sa `C:\src\flutter`
3. Add sa PATH: `C:\src\flutter\bin`
4. Run sa CMD:
```bash
flutter doctor
```

### Step 3: Setup Android Emulator

**Option A: Android Studio**
1. Install Android Studio
2. Open AVD Manager
3. Create virtual device (Pixel 6 recommended)
4. Start emulator

**Option B: Physical Device**
1. Enable Developer Options sa phone
2. Enable USB Debugging
3. Connect via USB
4. Run: `flutter devices`

### Step 4: Install Dependencies

```bash
cd c:\xampp\htdocs\RCC\rcc_mobile
flutter pub get
```

### Step 5: Configure API URL

**IMPORTANTE:** Edit `lib/config/api_config.dart`

**Para sa Android Emulator:**
```dart
static const String baseUrl = 'http://10.0.2.2/RCC/public/api';
```

**Para sa Physical Device:**
```dart
// Replace x with your PC's IP address
static const String baseUrl = 'http://192.168.1.x/RCC/public/api';
```

**Para makuha ang IP:**
```bash
ipconfig
# Tingnan ang IPv4 Address sa "Wireless LAN adapter Wi-Fi"
```

### Step 6: Run the App

```bash
flutter run
```

### Step 7: Test Login

Use the seeded admin account:
- Email: `admin`
- Password: `admin`

---

## API Testing (Optional)

Kung gusto mo i-test ang API manually gamit ang Postman or Thunder Client:

### 1. Login
```http
POST http://localhost/RCC/public/api/login
Content-Type: application/json

{
  "email": "admin",
  "password": "admin"
}
```

Response:
```json
{
  "token": "1|xxxxx...",
  "user": { ... }
}
```

### 2. Use Token sa Protected Routes
```http
GET http://localhost/RCC/public/api/dashboard
Authorization: Bearer 1|xxxxx...
```

---

## Common Issues

### 1. "Connection refused"
**Problema:** Hindi ma-connect sa API

**Solution:**
- Check kung running ang Apache sa XAMPP
- Verify ang URL sa `api_config.dart`
- Para sa physical device, gumamit ng local IP, hindi `localhost`
- Siguraduhing pareho ng network ang phone at PC (same WiFi)

### 2. "Certificate verification failed"
**Problema:** HTTPS issue

**Solution:**
- Gumamit ng `http://` hindi `https://` sa local
- I-check ang `android:usesCleartextTraffic="true"` sa AndroidManifest.xml

### 3. PDF not displaying
**Problema:** Certificate file is null or invalid

**Solution:**
- Check kung may `file_data` sa database
- Verify na base64 encoded ang PDF sa `certificates` table

### 4. File picker not working
**Problema:** Permission denied

**Solution:**
- Check permissions sa AndroidManifest.xml
- Para sa Android 13+, kailangan ng runtime permissions

---

## Build APK para sa Distribution

```bash
cd c:\xampp\htdocs\RCC\rcc_mobile

# Debug APK (larger file, with debug info)
flutter build apk

# Release APK (optimized)
flutter build apk --release

# Split APK by architecture (smaller files)
flutter build apk --split-per-abi
```

APK location: `build/app/outputs/flutter-apk/`

---

## Next Steps (Optional Enhancements)

1. **Push Notifications** - Para sa event reminders
2. **QR Code Scanner** - Para sa event attendance
3. **Offline Support** - Cache data locally
4. **Photo Upload** - Para sa profile picture
5. **Dark Mode** - Theme switching
6. **Localization** - Multi-language support

---

## File Checklist

✅ Laravel API:
- `routes/api.php`
- `app/Http/Controllers/Api/*.php` (6 controllers)
- `app/Models/User.php` (updated)

✅ Flutter App:
- `pubspec.yaml`
- `lib/main.dart`
- `lib/config/api_config.dart`
- `lib/services/auth_service.dart`
- `lib/models/*.dart` (3 models)
- `lib/screens/*.dart` (8 screens)
- `android/app/src/main/AndroidManifest.xml`
- `README.md`

---

## Support

Kung may issues ka, check ang:
1. Laravel logs: `storage/logs/laravel.log`
2. Flutter logs: `flutter run --verbose`
3. Network inspector sa Flutter DevTools

**TAPOS NA ANG SETUP!** 🎉

Subukan mo na i-run ang app at i-test lahat ng features.
