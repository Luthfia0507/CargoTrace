
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CargoTrace') | CargoTrace</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --sky: #58bdeb;
            --blue: #269ed9;
            --navy: #193d59;
            --text: #3c5c72;
            --muted: #829db1;
            --background: #f3f8ff;
            --white: #ffffff;
            --line: #e4eff7;
            --shadow: 0 8px 25px rgba(57,108,145,.07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', sans-serif;
            color: var(--text);
            background: var(--background);
            overflow-x: hidden;
        }

        button, input, select, textarea {
            font: inherit;
        }

        img, video, iframe {
            max-width: 100%;
        }

        /* DESKTOP LAYOUT */

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            width: 250px;
            height: 100vh;
            height: 100dvh;
            padding: 30px 20px 20px;
            overflow-y: auto;
            overflow-x: hidden;
            background: linear-gradient(180deg, #b9e8ff, #d9f0ff 55%, #e8eaff);
            scrollbar-width: thin;
            scrollbar-color: #8dcce9 transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #8dcce9;
            border-radius: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            margin-bottom: 38px;
            padding: 0 8px;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 14px;
            background: white;
            font-size: 23px;
            box-shadow: 0 5px 15px rgba(42,139,190,.12);
        }

        .brand h2 {
            color: #173f5d;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -.8px;
        }

        .brand small {
            display: block;
            color: #64849c;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .menu-label {
            flex-shrink: 0;
            margin: 0 0 13px;
            padding: 0 12px;
            color: #7896aa;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-shrink: 0;
            margin-bottom: 7px;
            padding: 13px 15px;
            border-radius: 13px;
            color: #52758f;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
        }

        .nav-item:hover {
            color: #218ec6;
            background: rgba(255,255,255,.65);
            transform: translateX(3px);
        }

        .nav-item.active {
            color: #168dc9;
            background: white;
            box-shadow: 0 6px 18px rgba(51,145,193,.15);
        }

        .nav-icon {
            width: 24px;
            min-width: 24px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            flex-shrink: 0;
            margin-top: auto;
            padding: 22px 12px 0;
            border-top: 1px solid rgba(255,255,255,.65);
        }

        .sidebar-bottom p {
            color: #64849c;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.7;
        }

        .logout-form {
            margin-top: 12px;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 12px;
            background: rgba(255,255,255,.6);
            color: #52758f;
            text-align: left;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
        }

        .logout-button:hover {
            color: #d96f78;
            background: white;
        }

        /* MAIN AREA */

        .main {
            width: calc(100% - 250px);
            min-width: 0;
            min-height: 100vh;
            margin-left: 250px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            min-width: 0;
            margin-bottom: 30px;
        }

        .breadcrumb {
            min-width: 0;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-shrink: 0;
        }

        .demo-label {
            padding: 8px 14px;
            border: 1px solid #c7efda;
            border-radius: 30px;
            background: #e0f8ec;
            color: #319875;
            font-size: 11px;
            font-weight: 900;
            white-space: nowrap;
        }

        .live-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 5px;
            border-radius: 50%;
            background: #36b987;
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 13px;
            background: white;
            color: var(--blue);
            font-weight: 900;
            box-shadow: 0 4px 12px rgba(40,100,140,.08);
        }

        .mobile-menu-button,
        .mobile-sidebar-header,
        .sidebar-overlay {
            display: none;
        }

        .notice {
            margin-bottom: 18px;
            padding: 13px 17px;
            border-radius: 12px;
            background: #dff7ec;
            color: #278a69;
            font-size: 13px;
            font-weight: 800;
        }

        .error-notice {
            background: #ffe5e5;
            color: #bd5555;
        }

        .page-content {
            width: 100%;
            min-width: 0;
        }

        /* MEDIUM SCREEN */

        @media (max-width: 1100px) and (min-width: 769px) {
            .main {
                padding: 25px;
            }
        }

        /* MOBILE DRAWER */

        @media (max-width: 768px) {
            body.sidebar-open {
                overflow: hidden;
                touch-action: none;
            }

            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1100;
                width: min(290px, 86vw);
                height: 100vh;
                height: 100dvh;
                padding: 16px 17px 22px;
                overflow-y: auto;
                overscroll-behavior: contain;
                transform: translateX(-110%);
                transition: transform .28s ease;
                box-shadow: 10px 0 35px rgba(25,61,89,.16);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .mobile-sidebar-header {
                display: flex;
                justify-content: flex-end;
                margin-bottom: 10px;
            }

            .mobile-close-button {
                display: grid;
                place-items: center;
                width: 38px;
                height: 38px;
                border: 0;
                border-radius: 11px;
                background: rgba(255,255,255,.8);
                color: #52758f;
                font-size: 23px;
                cursor: pointer;
            }

            .brand {
                margin-bottom: 27px;
            }

            .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1050;
                background: rgba(18,43,63,.42);
                opacity: 0;
                visibility: hidden;
                transition: opacity .25s ease, visibility .25s ease;
            }

            .sidebar-overlay.show {
                opacity: 1;
                visibility: visible;
            }

            .sidebar-bottom {
                margin-top: 25px;
            }

            .main {
                width: 100%;
                min-height: 100vh;
                margin-left: 0;
                padding: 15px 16px 28px;
            }

            .topbar {
                display: flex;
                align-items: center;
                gap: 11px;
                margin-bottom: 20px;
                padding-bottom: 13px;
                border-bottom: 1px solid var(--line);
            }

            .mobile-menu-button {
                display: grid;
                place-items: center;
                flex-shrink: 0;
                width: 42px;
                height: 42px;
                border: 1px solid #e7f0f7;
                border-radius: 13px;
                background: white;
                color: var(--blue);
                font-size: 22px;
                box-shadow: 0 3px 10px rgba(40,100,140,.06);
                cursor: pointer;
            }

            .breadcrumb {
                flex: 1;
                font-size: 12px;
                line-height: 1.4;
            }

            .topbar-right {
                gap: 8px;
            }

            .demo-label {
                padding: 7px 9px;
                font-size: 9px;
            }

            .avatar {
                width: 36px;
                height: 36px;
                min-width: 36px;
                border-radius: 11px;
            }

            /* Common mobile form improvements */

            .main input,
            .main select,
            .main textarea {
                max-width: 100%;
                min-width: 0;
                font-size: 16px;
            }

            .main button,
            .main a {
                -webkit-tap-highlight-color: transparent;
            }

            .main img,
            .main video,
            .main iframe {
                max-width: 100%;
            }

            /* Tables scroll inside their own wrapper */
            .main table {
                max-width: 100%;
            }

            .main .table-wrap,
            .main .table-responsive {
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 420px) {
            .main {
                padding: 12px 12px 24px;
            }

            .topbar {
                gap: 8px;
                margin-bottom: 17px;
            }

            .mobile-menu-button {
                width: 39px;
                height: 39px;
            }

            .breadcrumb {
                font-size: 11px;
            }

            .demo-label {
                padding: 6px 7px;
                font-size: 8px;
            }

            .avatar {
                width: 33px;
                height: 33px;
                min-width: 33px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="layout">
    <aside class="sidebar" id="cargoSidebar">
        <div class="mobile-sidebar-header">
            <button type="button" class="mobile-close-button"
                    id="closeSidebar" aria-label="Tutup menu">&times;</button>
        </div>

        <div class="brand">
            <div class="brand-icon">🌐</div>
            <div>
                <h2>CargoTrace</h2>
                <small>SHIPMENT VISIBILITY</small>
            </div>
        </div>

        @php
            $role = strtolower(auth()->user()->role?->name ?? '');
            $isAdmin = $role === 'admin';
            $isStaff = in_array($role, ['admin', 'operator'], true);

            $unreadQuery = auth()->user()->notifications()->whereNull('read_at');

            if ($role === 'customer') {
                $verifiedShipments = session('customer_shipment_access', []);
                $verifiedShipmentIds = [];

                if (is_array($verifiedShipments)) {
                    foreach ($verifiedShipments as $shipmentId => $verifiedAt) {
                        $age = is_numeric($verifiedAt)
                            ? now()->timestamp - (int) $verifiedAt
                            : -1;

                        if ($age >= 0 && $age <= 1800) {
                            $verifiedShipmentIds[] = (int) $shipmentId;
                        } else {
                            session()->forget('customer_shipment_access.' . $shipmentId);
                        }
                    }
                }

                if (empty($verifiedShipmentIds)) {
                    $unreadQuery->whereRaw('1 = 0');
                } else {
                    $unreadQuery->whereIn('shipment_id', array_unique($verifiedShipmentIds));
                }
            }

            $unreadNotifications = $unreadQuery->count();
        @endphp

        <div class="menu-label">MAIN MENU</div>

        <a href="{{ route('dashboard') }}"
           class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('shipments.index') }}"
           class="nav-item {{ request()->routeIs('shipments.*') || request()->routeIs('tracking.*') ? 'active' : '' }}">
            <span class="nav-icon">📦</span>
            <span>Shipments</span>
        </a>

        <a href="{{ route('notifications.index') }}"
           class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
            <span class="nav-icon">🔔</span>
            <span>
                Notifications
                @if($unreadNotifications > 0)
                    <span style="background:#e87979;color:white;border-radius:20px;padding:2px 7px;font-size:10px;margin-left:3px;">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </span>
        </a>

        @if($isStaff)
            <a href="{{ route('eta-delay.index') }}"
               class="nav-item {{ request()->routeIs('eta-delay.*') ? 'active' : '' }}">
                <span class="nav-icon">⏱️</span><span>ETA & Delay</span>
            </a>

            <a href="{{ route('customers.index') }}"
               class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span><span>Customers</span>
            </a>

            <a href="{{ route('exceptions.index') }}"
               class="nav-item {{ request()->routeIs('exceptions.*') ? 'active' : '' }}">
                <span class="nav-icon">⚠️</span><span>Exceptions</span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="nav-icon">📊</span><span>Reports</span>
            </a>

            <div class="menu-label" style="margin-top:30px;">MANAGEMENT</div>

            <a href="{{ route('carriers.index') }}"
               class="nav-item {{ request()->routeIs('carriers.*') ? 'active' : '' }}">
                <span class="nav-icon">🚢</span><span>Carriers</span>
            </a>

            <a href="{{ route('locations.index') }}"
               class="nav-item {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                <span class="nav-icon">🌍</span><span>Locations</span>
            </a>
        @endif

        @if($isAdmin)
            <a href="{{ route('users.index') }}"
               class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span><span>Users</span>
            </a>

            <a href="{{ route('audit-logs.index') }}"
               class="nav-item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span><span>Audit Logs</span>
            </a>
        @endif

        <div class="sidebar-bottom">
            <p>International Shipment Monitoring</p>
            <p>© {{ date('Y') }} CargoTrace</p>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-button">↪ &nbsp; Logout</button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">
        <div class="topbar">
            <button type="button" class="mobile-menu-button"
                    id="openSidebar" aria-label="Buka menu"
                    aria-expanded="false" aria-controls="cargoSidebar">
                ☰
            </button>

            <div class="breadcrumb">
                Workspace &nbsp;/&nbsp;
                <strong>@yield('page-heading', 'Dashboard')</strong>
            </div>

            <div class="topbar-right">
                <div class="demo-label">
                    <span class="live-dot"></span> DEMO DATA
                </div>
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
            </div>
        </div>

        <div class="page-content">
            @yield('content')
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('cargoSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    if (!sidebar || !overlay || !openButton || !closeButton) return;

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
        document.body.classList.add('sidebar-open');
        openButton.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        openButton.setAttribute('aria-expanded', 'false');
    }

    openButton.addEventListener('click', openSidebar);
    closeButton.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSidebar();
    });

    sidebar.querySelectorAll('.nav-item').forEach(function (link) {
        link.addEventListener('click', closeSidebar);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) closeSidebar();
    });
});
</script>

@stack('scripts')
</body>
</html>
