<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Red Cross Certificate System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            background: #F0F2F5;
        }

        /* Left panel */
        .auth-left {
            width: 45%;
            background: linear-gradient(160deg, #CC0000 0%, #7B0000 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            top: -100px; right: -100px;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            bottom: -80px; left: -80px;
        }

        .auth-cross {
            width: 80px; height: 80px;
            background: white;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 28px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            position: relative; z-index: 1;
        }

        .auth-cross svg { width: 52px; height: 52px; }

        .auth-left h1 {
            color: white;
            font-size: 28px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 12px;
            position: relative; z-index: 1;
        }

        .auth-left p {
            color: rgba(255,255,255,0.75);
            text-align: center;
            font-size: 15px;
            line-height: 1.6;
            max-width: 320px;
            position: relative; z-index: 1;
        }

        .auth-features {
            margin-top: 40px;
            position: relative; z-index: 1;
            width: 100%;
            max-width: 320px;
        }

        .auth-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            color: rgba(255,255,255,0.85);
            font-size: 14px;
        }

        .auth-feature-item i {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* Right panel */
        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .auth-form-box {
            width: 100%;
            max-width: 420px;
        }

        .auth-form-box h2 {
            font-size: 26px;
            font-weight: 800;
            color: #1A1A1A;
            margin-bottom: 6px;
        }

        .auth-form-box .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #E8E8E8;
            padding: 11px 14px;
            font-size: 14px;
            transition: all .2s;
        }

        .form-control:focus {
            border-color: #CC0000;
            box-shadow: 0 0 0 3px rgba(204,0,0,0.1);
        }

        .btn-signin {
            width: 100%;
            background: linear-gradient(135deg, #CC0000, #990000);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            margin-top: 8px;
        }

        .btn-signin:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(204,0,0,0.35);
        }

        .oauth-btn-sm {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 9px 12px;
            border-radius: 10px;
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            border: 1.5px solid #E8E8E8;
            color: #333; background: white;
            transition: all .2s;
        }
        .oauth-btn-sm:hover { background: #F8F8F8; color: #333; }

        .divider {
            text-align: center;
            color: #CCC;
            font-size: 13px;
            margin: 20px 0;
            position: relative;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #E8E8E8;
        }

        .divider::before { left: 0; }
        .divider::after  { right: 0; }

        @media (max-width: 768px) {
            .auth-left { display: none; }
            .auth-right { padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-left">
        <div class="auth-cross">
            <svg viewBox="0 0 52 52" fill="none">
                <rect x="18" y="2" width="16" height="48" rx="4" fill="#CC0000"/>
                <rect x="2" y="18" width="48" height="16" rx="4" fill="#CC0000"/>
            </svg>
        </div>
        <h1>Philippine Red Cross</h1>
        <p>Certificate Management System for events, training, and volunteer activities.</p>
        <div class="auth-features">
            <div class="auth-feature-item">
                <i class="bi bi-award"></i>
                <span>Automated certificate generation</span>
            </div>
            <div class="auth-feature-item">
                <i class="bi bi-calendar-check"></i>
                <span>Event registration & attendance</span>
            </div>
            <div class="auth-feature-item">
                <i class="bi bi-bell"></i>
                <span>Real-time notifications</span>
            </div>
            <div class="auth-feature-item">
                <i class="bi bi-geo-alt"></i>
                <span>Event location mapping</span>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-box">
            <h2>Welcome back</h2>
            <p class="subtitle">Sign in to your account to continue</p>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username / Email</label>
                    <input type="text" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required autofocus
                           placeholder="Enter your username or email">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required placeholder="Enter your password">
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember" style="font-size:13px;color:#666;">Remember me</label>
                    </div>
                </div>
                <button type="submit" class="btn-signin">Sign In</button>
            </form>

            @if(session('error'))
            <div style="background:#FFF0F0;border:1px solid #FFB3B3;border-radius:8px;padding:12px;margin-top:12px;color:#CC0000;font-size:13px;">
                <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
            </div>
            @endif

            <div class="divider">or</div>

            <div class="row g-2 mb-3">
                <div class="col-12">
                    @if(config('services.google.client_id') && config('services.google.client_id') !== 'your-google-client-id')
                    <a href="{{ route('social.redirect', 'google') }}" class="oauth-btn-sm">
                    @else
                    <a href="#" class="oauth-btn-sm" onclick="event.preventDefault(); alert('Google OAuth not yet configured.')">
                    @endif
                        <svg width="16" height="16" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                        Continue with Google
                    </a>
                </div>
            </div>

            <p class="text-center" style="font-size:13px;color:#888;">
                Don't have an account?
                <a href="{{ route('register') }}" style="color:#CC0000;font-weight:600;text-decoration:none;">Register here</a>
            </p>

            <p class="text-center mt-4" style="font-size:11px;color:#BBB;">
                © {{ date('Y') }} Philippine Red Cross. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
