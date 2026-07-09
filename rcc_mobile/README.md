# RCC Blood Donor Mobile App

Flutter mobile application para sa RCC Blood Donor Management System.

## Features

- **Login/Register** - Email/password authentication
- **Dashboard** - Overview ng events at certificates
- **Events** - Browse at register para sa blood donation events
- **Certificates** - View at download ng PDF certificates
- **Blood Donor Booklet** - Medical record upload, donation history, downloadable booklet
- **Profile** - View user information at logout

## Setup Instructions

### Prerequisites

1. Install Flutter SDK: https://docs.flutter.dev/get-started/install
2. Install Android Studio (para sa Android emulator)
3. Siguraduhing running ang XAMPP at naka-setup ang Laravel API

### Installation

```bash
cd c:\xampp\htdocs\RCC\rcc_mobile

# Install dependencies
flutter pub get

# Check kung okay ang setup
flutter doctor
```

### Configuration

**IMPORTANTE:** I-configure ang API URL sa `lib/config/api_config.dart`

```dart
// Para sa Android Emulator (default):
static const String baseUrl = 'http://10.0.2.2/RCC/public/api';

// Para sa physical device (replace x with your PC's local IP):
// static const String baseUrl = 'http://192.168.1.x/RCC/public/api';

// Para makuha ang IP ng PC mo:
// Windows: ipconfig (tingnan ang "IPv4 Address")
```

### Running the App

**Android Emulator:**
```bash
flutter run
```

**Physical Device:**
1. Enable USB Debugging sa phone settings
2. Connect phone via USB
3. Run: `flutter devices` (check kung nakita ang device)
4. Run: `flutter run`

## API Endpoints

Lahat ng API endpoints ay available sa `c:\xampp\htdocs\RCC\routes\api.php`

### Public Routes
- `POST /api/login` - Login
- `POST /api/register` - Register new user

### Protected Routes (requires Bearer token)
- `GET /api/dashboard` - Dashboard data
- `GET /api/events` - List events
- `POST /api/events/{id}/register` - Register for event
- `GET /api/certificates` - List certificates
- `GET /api/certificates/{id}/download` - Download PDF
- `GET /api/booklet` - Blood donor booklet data
- `POST /api/booklet/upload-medical` - Upload medical record
- `GET /api/profile` - User profile

## Project Structure

```
lib/
├── config/
│   └── api_config.dart          # API configuration
├── models/
│   ├── user.dart                # User model
│   ├── event.dart               # Event & Registration models
│   └── certificate.dart         # Certificate model
├── screens/
│   ├── login_screen.dart        # Login page
│   ├── register_screen.dart     # Registration page
│   ├── home_screen.dart         # Main screen with bottom nav
│   ├── dashboard_screen.dart    # Dashboard
│   ├── events_screen.dart       # Events list & registration
│   ├── certificates_screen.dart # Certificates list & download
│   ├── booklet_screen.dart      # Blood donor booklet
│   └── profile_screen.dart      # User profile
├── services/
│   └── auth_service.dart        # Authentication service
└── main.dart                    # App entry point
```

## Testing

### Test Users
Gamit ang seeder na naka-setup sa Laravel:

**Admin Account:**
- Email: `admin`
- Password: `admin`

## Common Issues

### "SocketException: Connection refused"
- Check kung running ang XAMPP Apache
- Verify ang API URL sa `api_config.dart`
- Para sa physical device, gumamit ng local IP hindi `localhost`

### "Unable to load asset"
- Run: `flutter clean && flutter pub get`

### PDF not displaying
- Siguraduhing may `file_data` ang certificate sa database
- Check ang `CertificateController` kung base64 encoded ang PDF

## Build for Release

```bash
# Android APK
flutter build apk --release

# Android App Bundle (for Google Play)
flutter build appbundle --release
```

APK location: `build/app/outputs/flutter-apk/app-release.apk`

## Dependencies

- **http** - HTTP client para sa API calls
- **provider** - State management
- **shared_preferences** - Local storage para sa auth token
- **syncfusion_flutter_pdfviewer** - PDF viewing
- **file_picker** - File selection
- **url_launcher** - Open maps
- **intl** - Date formatting
- **flutter_datetime_picker_plus** - Date picker

## Support

Para sa issues o questions, contact ang RCC development team.
