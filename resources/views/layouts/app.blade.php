<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Red Cross Certificate System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --rc-red:     #CC0000;
            --rc-red-dark:#990000;
            --rc-red-light:#FF3333;
            --rc-white:   #FFFFFF;
            --rc-gray:    #F5F5F5;
            --rc-dark:    #1A1A1A;
            --rc-text:    #333333;
            --sidebar-w:  260px;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #F0F2F5;
            color: var(--rc-text);
            margin: 0;
        }

        /* ── Sidebar ── */
        .rc-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: linear-gradient(180deg, #CC0000 0%, #8B0000 100%);
            display: flex;
            flex-direction: column;
            z-index: 200;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }

        .rc-sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rc-sidebar-brand .brand-icon {
            width: 44px; height: 44px;
            background: white;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .rc-sidebar-brand .brand-icon svg {
            width: 28px; height: 28px;
        }

        .rc-sidebar-brand .brand-text {
            color: white;
            line-height: 1.2;
        }

        .rc-sidebar-brand .brand-text strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .rc-sidebar-brand .brand-text span {
            font-size: 11px;
            opacity: 0.8;
            font-weight: 400;
        }

        .rc-sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
        }

        .rc-nav-section {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            padding: 12px 8px 6px;
        }

        .rc-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .rc-nav-link i { font-size: 16px; width: 20px; text-align: center; }

        .rc-nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .rc-nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
            box-shadow: inset 3px 0 0 white;
        }

        .rc-sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .rc-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            margin-bottom: 10px;
        }

        .rc-user-avatar {
            width: 34px; height: 34px;
            background: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--rc-red);
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .rc-user-name { color: white; font-size: 13px; font-weight: 600; }
        .rc-user-role { color: rgba(255,255,255,0.6); font-size: 11px; }

        .rc-logout-btn {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            border-radius: 8px;
            padding: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }

        .rc-logout-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        /* ── Main Content ── */
        .rc-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        .rc-topbar {
            background: white;
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #E8E8E8;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        }

        .rc-topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--rc-dark);
        }

        .rc-topbar-title span {
            color: var(--rc-red);
        }

        .rc-topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ── Notification Bell ── */
        .rc-notif-btn {
            position: relative;
            width: 38px; height: 38px;
            border-radius: 10px;
            background: #F5F5F5;
            border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: background .2s;
            color: #555;
            font-size: 18px;
        }

        .rc-notif-btn:hover { background: #EAEAEA; }

        .rc-notif-badge {
            position: absolute;
            top: 4px; right: 4px;
            width: 16px; height: 16px;
            background: var(--rc-red);
            border-radius: 50%;
            font-size: 9px;
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            border: 2px solid white;
        }

        /* ── Page Content ── */
        .rc-content {
            padding: 28px;
            flex: 1;
        }

        /* ── Cards ── */
        .rc-card {
            background: white;
            border-radius: 14px;
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .rc-card-header {
            padding: 18px 22px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rc-card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--rc-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rc-card-title i { color: var(--rc-red); }

        /* ── Stat Cards ── */
        .rc-stat-card {
            border-radius: 14px;
            padding: 22px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .rc-stat-card::after {
            content: '';
            position: absolute;
            right: -20px; top: -20px;
            width: 100px; height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }

        .rc-stat-card .stat-num {
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }

        .rc-stat-card .stat-label {
            font-size: 13px;
            opacity: 0.85;
            font-weight: 500;
        }

        .rc-stat-card .stat-icon {
            position: absolute;
            right: 20px; top: 50%;
            transform: translateY(-50%);
            font-size: 40px;
            opacity: 0.2;
        }

        /* ── Buttons ── */
        .btn-rc {
            background: var(--rc-red);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s;
        }

        .btn-rc:hover {
            background: var(--rc-red-dark);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(204,0,0,0.3);
        }

        .btn-rc-outline {
            background: transparent;
            color: var(--rc-red);
            border: 1.5px solid var(--rc-red);
            border-radius: 8px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s;
        }

        .btn-rc-outline:hover {
            background: var(--rc-red);
            color: white;
        }

        /* ── Tables ── */
        .rc-table { width: 100%; border-collapse: collapse; }
        .rc-table th {
            background: #F8F8F8;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            border-bottom: 1px solid #EFEFEF;
        }
        .rc-table td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid #F5F5F5;
            vertical-align: middle;
        }
        .rc-table tr:hover td { background: #FAFAFA; }
        .rc-table tr:last-child td { border-bottom: none; }

        /* ── Badges ── */
        .rc-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        /* ── Alerts ── */
        .rc-alert-success { background: #F0FFF4; border-left: 4px solid #22C55E; color: #166534; border-radius: 8px; padding: 12px 16px; }
        .rc-alert-error   { background: #FFF5F5; border-left: 4px solid #EF4444; color: #991B1B; border-radius: 8px; padding: 12px 16px; }

        /* ── Form Controls ── */
        .form-control:focus, .form-select:focus {
            border-color: var(--rc-red);
            box-shadow: 0 0 0 3px rgba(204,0,0,0.1);
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #DDD; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #BBB; }

        /* ── Mobile Responsive ── */
        @media (max-width: 768px) {
            :root { --sidebar-w: 0px; }

            .rc-sidebar {
                transform: translateX(-100%);
                transition: transform .3s ease;
                width: 260px;
                z-index: 300;
            }

            .rc-sidebar.open {
                transform: translateX(0);
            }

            .rc-main {
                margin-left: 0 !important;
            }

            .rc-topbar {
                padding: 0 16px;
            }

            .rc-content {
                padding: 16px;
            }

            .rc-stat-card {
                padding: 16px;
            }

            .rc-stat-card .stat-num {
                font-size: 24px;
            }

            /* Hamburger button */
            .rc-hamburger {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 38px; height: 38px;
                background: #F5F5F5;
                border: none;
                border-radius: 10px;
                cursor: pointer;
                font-size: 18px;
                color: #333;
                margin-right: 10px;
            }

            /* Overlay */
            .rc-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 299;
            }

            .rc-overlay.open { display: block; }

            /* Tables scroll */
            .table-responsive { overflow-x: auto; }
            .rc-table { min-width: 500px; }

            /* Cards full width */
            .row > [class*="col-md"] { width: 100% !important; }
        }

        @media (min-width: 769px) {
            .rc-hamburger { display: none !important; }
        }
        .rc-page-header {
            margin-bottom: 24px;
        }
        .rc-page-header h4 {
            font-size: 22px;
            font-weight: 800;
            color: var(--rc-dark);
            margin: 0;
        }
        .rc-page-header p {
            color: #888;
            font-size: 13px;
            margin: 4px 0 0;
        }

        /* ── Red Cross Cross Symbol ── */
        .rc-cross {
            display: inline-block;
            position: relative;
            width: 28px; height: 28px;
        }
        .rc-cross::before, .rc-cross::after {
            content: '';
            position: absolute;
            background: var(--rc-red);
            border-radius: 2px;
        }
        .rc-cross::before { width: 10px; height: 28px; left: 9px; top: 0; }
        .rc-cross::after  { width: 28px; height: 10px; left: 0; top: 9px; }
    </style>
</head>
<body>
@auth
<div class="rc-sidebar">
    {{-- Brand --}}
    <div class="rc-sidebar-brand">
        <div class="brand-icon">
            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="14" y="2" width="12" height="36" rx="3" fill="#CC0000"/>
                <rect x="2" y="14" width="36" height="12" rx="3" fill="#CC0000"/>
            </svg>
        </div>
        <div class="brand-text">
            <strong>Philippine Red Cross</strong>
            <span>Certificate System</span>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="rc-sidebar-nav">
        @if(auth()->user()->isAdmin())
        <div class="rc-nav-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="rc-nav-link @if(request()->routeIs('admin.dashboard')) active @endif">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <div class="rc-nav-section">Management</div>
        <a href="{{ route('admin.events.index') }}" class="rc-nav-link @if(request()->routeIs('admin.events.*')) active @endif">
            <i class="bi bi-calendar-event"></i> Events
        </a>
        <a href="{{ route('admin.facilitators.index') }}" class="rc-nav-link @if(request()->routeIs('admin.facilitators.*')) active @endif">
            <i class="bi bi-person-badge"></i> Facilitators
        </a>
        <a href="{{ route('admin.blood-donations.index') }}" class="rc-nav-link @if(request()->routeIs('admin.blood-donations.*')) active @endif">
            <i class="bi bi-droplet-fill"></i> Blood Donations
        </a>
        @else
        <div class="rc-nav-section">Main</div>
        <a href="{{ route('member.dashboard') }}" class="rc-nav-link @if(request()->routeIs('member.dashboard')) active @endif">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <div class="rc-nav-section">Events</div>
        <a href="{{ route('member.events.index') }}" class="rc-nav-link @if(request()->routeIs('member.events.*')) active @endif">
            <i class="bi bi-calendar-event"></i> Events
        </a>
        <a href="{{ route('member.certificates.index') }}" class="rc-nav-link @if(request()->routeIs('member.certificates.*')) active @endif">
            <i class="bi bi-award"></i> My Certificates
        </a>
        <a href="{{ route('member.booklet.index') }}" class="rc-nav-link @if(request()->routeIs('member.booklet.*')) active @endif">
            <i class="bi bi-droplet-fill"></i> Donor Booklet
        </a>
        <a href="{{ route('member.profile.edit') }}" class="rc-nav-link @if(request()->routeIs('member.profile.*')) active @endif">
            <i class="bi bi-person-gear"></i> My Profile
        </a>
        @endif
    </nav>

    {{-- Footer --}}
    <div class="rc-sidebar-footer">
        <div class="rc-user-info">
            <div class="rc-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="rc-user-name">{{ Str::limit(auth()->user()->name, 18) }}</div>
                <div class="rc-user-role">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rc-logout-btn">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<div class="rc-main">
    {{-- Mobile overlay --}}
    <div class="rc-overlay" id="sidebarOverlay"></div>

    {{-- Topbar --}}
    <div class="rc-topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="rc-hamburger" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <div class="rc-topbar-title">
                @yield('page-title', 'Dashboard')
            </div>
        </div>
        <div class="rc-topbar-right">
            @if(!auth()->user()->isAdmin())
            <div class="dropdown">
                <button class="rc-notif-btn" data-bs-toggle="dropdown">
                    <i class="bi bi-bell"></i>
                    @if(auth()->user()->unreadNotifications->count())
                    <span class="rc-notif-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:300px;max-height:360px;overflow-y:auto;border-radius:12px;">
                    <li class="px-3 py-2 border-bottom">
                        <span class="fw-bold small">Notifications</span>
                    </li>
                    @forelse(auth()->user()->unreadNotifications->take(5) as $notif)
                    <li class="dropdown-item py-2 small">
                        <div class="d-flex gap-2 align-items-start">
                            <div style="width:8px;height:8px;background:var(--rc-red);border-radius:50%;margin-top:5px;flex-shrink:0;"></div>
                            <div>
                                {{ $notif->data['message'] ?? '' }}
                                <div class="text-muted" style="font-size:11px;">{{ $notif->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="dropdown-item text-muted small py-3 text-center">No new notifications</li>
                    @endforelse
                    @if(auth()->user()->unreadNotifications->count())
                    <li class="border-top">
                        <form method="POST" action="{{ route('member.notifications.read-all') }}">
                            @csrf
                            <button class="dropdown-item small text-center py-2" style="color:var(--rc-red);">Mark all as read</button>
                        </form>
                    </li>
                    @endif
                </ul>
            </div>
            @endif
            <div style="width:1px;height:24px;background:#E8E8E8;"></div>
            <div style="font-size:13px;color:#666;font-weight:500;">
                <i class="bi bi-person-circle me-1" style="color:var(--rc-red);"></i>
                {{ Str::limit(auth()->user()->name, 20) }}
            </div>
            {{-- Mobile logout button --}}
            <form method="POST" action="{{ route('logout') }}" class="d-md-none">
                @csrf
                <button type="submit" style="background:none;border:none;color:var(--rc-red);font-size:13px;font-weight:600;cursor:pointer;padding:6px 10px;border-radius:8px;background:#FFF0F0;">
                    <i class="bi bi-box-arrow-left me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Content --}}
    <div class="rc-content">
        @if(session('success')){{-- Handled by SweetAlert --}}@endif
        @if(session('error')){{-- Handled by SweetAlert --}}@endif
        @yield('content')
    </div>
</div>

@else
@yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    @if(session('success'))
    Swal.fire({
        toast: true, position: 'top-end',
        icon: 'success',
        title: '{{ addslashes(session('success')) }}',
        showConfirmButton: false,
        timer: 3000, timerProgressBar: true,
        background: '#fff',
        iconColor: '#CC0000',
    });
    @endif

    @if(session('error'))
    Swal.fire({
        toast: true, position: 'top-end',
        icon: 'error',
        title: '{{ addslashes(session('error')) }}',
        showConfirmButton: false,
        timer: 4000, timerProgressBar: true,
    });
    @endif

    @if($errors->any())
    Swal.fire({
        toast: true, position: 'top-end',
        icon: 'warning',
        title: 'Please check the form for errors.',
        showConfirmButton: false,
        timer: 4000, timerProgressBar: true,
    });
    @endif

    // Delete confirmation
    document.querySelectorAll('.swal-delete-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var name = form.dataset.name ? '"' + form.dataset.name + '"' : 'this item';
            Swal.fire({
                title: 'Delete ' + name + '?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#CC0000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                borderRadius: '14px',
            }).then(function(result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });

});
</script>
@stack('scripts')
<script>
// Mobile sidebar toggle
var hamburger = document.getElementById('hamburgerBtn');
var sidebar   = document.querySelector('.rc-sidebar');
var overlay   = document.getElementById('sidebarOverlay');

if (hamburger) {
    hamburger.addEventListener('click', function() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    });
}
if (overlay) {
    overlay.addEventListener('click', function() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
    });
}
</script>
</body>
</html>
