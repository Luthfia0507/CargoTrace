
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            padding: 30px 20px;
            background: linear-gradient(180deg, #b9e8ff, #d9f0ff 55%, #e8eaff);
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
            padding: 0 8px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: white;
            display: grid;
            place-items: center;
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
            font-size: 10px;
            letter-spacing: 2px;
            color: #64849c;
            font-weight: 800;
        }

        .menu-label {
            color: #7896aa;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.8px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 13px;
            text-decoration: none;
            color: #52758f;
            font-size: 14px;
            font-weight: 800;
            transition: .2s ease;
        }

        .nav-item:hover {
            background: rgba(255,255,255,.65);
            color: #218ec6;
            transform: translateX(3px);
        }

        .nav-item.active {
            background: white;
            color: #168dc9;
            box-shadow: 0 6px 18px rgba(51,145,193,.15);
        }

        .nav-icon {
            width: 24px;
            text-align: center;
            font-size: 17px;
        }

        .nav-disabled {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 13px;
            color: #7896aa;
            font-size: 14px;
            font-weight: 800;
            opacity: .65;
            cursor: default;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px 12px 0;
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
            border: 0;
            background: rgba(255,255,255,.6);
            color: #52758f;
            padding: 12px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            text-align: left;
        }

        .logout-button:hover {
            background: white;
            color: #d96f78;
        }

        /* MAIN CONTENT */
        .main {
            width: calc(100% - 250px);
            min-height: 100vh;
            margin-left: 250px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .breadcrumb {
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
        }

        .demo-label {
            background: #e0f8ec;
            color: #319875;
            border: 1px solid #c7efda;
            border-radius: 30px;
            padding: 8px 14px;
            font-size: 11px;
            font-weight: 900;
        }

        .live-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #36b987;
            border-radius: 50%;
            margin-right: 5px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: white;
            color: #269ed9;
            display: grid;
            place-items: center;
            font-weight: 900;
            box-shadow: 0 4px 12px rgba(40,100,140,.08);
        }

        /* NOTIFICATION */
        .notice {
            padding: 13px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 800;
            background: #dff7ec;
            color: #278a69;
        }

        .error-notice {
            background: #ffe5e5;
            color: #bd5555;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .main {
                padding: 25px;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand h2,
            .brand small,
            .menu-label,
            .nav-text,
            .sidebar-bottom {
                display: none;
            }

            .nav-item,
            .nav-disabled {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                width: calc(100% - 75px);
                margin-left: 75px;
                padding: 20px 14px;
            }

            .topbar {
                gap: 10px;
            }

            .demo-label {
                font-size: 9px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="layout">

    <aside class="sidebar">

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

            $unreadQuery = auth()->user()
                ->notifications()
                ->whereNull('read_at');

            if ($role === 'customer') {
                $verifiedShipments = session(
                    'customer_shipment_access',
                    []
                );

                $verifiedShipmentIds = [];

                if (is_array($verifiedShipments)) {
                    foreach ($verifiedShipments as $shipmentId => $verifiedAt) {
                        $age = is_numeric($verifiedAt)
                            ? now()->timestamp - (int) $verifiedAt
                            : -1;

                        if ($age >= 0 && $age <= 1800) {
                            $verifiedShipmentIds[] = (int) $shipmentId;
                        } else {
                            session()->forget(
                                'customer_shipment_access.' . $shipmentId
                            );
                        }
                    }
                }

                if (empty($verifiedShipmentIds)) {
                    $unreadQuery->whereRaw('1 = 0');
                } else {
                    $unreadQuery->whereIn(
                        'shipment_id',
                        array_unique($verifiedShipmentIds)
                    );
                }
            }

            $unreadNotifications = $unreadQuery->count();
        @endphp

        <div class="menu-label">MAIN MENU</div>

        <a href="{{ route('dashboard') }}"
        class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ route('shipments.index') }}"
        class="nav-item {{ request()->routeIs('shipments.*') || request()->routeIs('tracking.*') ? 'active' : '' }}">
            <span class="nav-icon">📦</span>
            <span class="nav-text">Shipments</span>
        </a>

        <a href="{{ route('notifications.index') }}"
        class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
            <span class="nav-icon">🔔</span>
            <span class="nav-text">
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
                <span class="nav-icon">⏱️</span>
                <span class="nav-text">ETA & Delay</span>
            </a>

            <a href="{{ route('customers.index') }}"
            class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span>
                <span class="nav-text">Customers</span>
            </a>

            <a href="{{ route('exceptions.index') }}"
            class="nav-item {{ request()->routeIs('exceptions.*') ? 'active' : '' }}">
                <span class="nav-icon">⚠️</span>
                <span class="nav-text">Exceptions</span>
            </a>

            <a href="{{ route('reports.index') }}"
            class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="nav-icon">📊</span>
                <span class="nav-text">Reports</span>
            </a>

            <div class="menu-label" style="margin-top: 30px;">MANAGEMENT</div>

            <a href="{{ route('carriers.index') }}"
            class="nav-item {{ request()->routeIs('carriers.*') ? 'active' : '' }}">
                <span class="nav-icon">🚢</span>
                <span class="nav-text">Carriers</span>
            </a>

            <a href="{{ route('locations.index') }}"
            class="nav-item {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                <span class="nav-icon">🌍</span>
                <span class="nav-text">Locations</span>
            </a>

        @endif

        @if($isAdmin)
            <a href="{{ route('users.index') }}"
            class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span>
                <span class="nav-text">Users</span>
            </a>

            <a href="{{ route('audit-logs.index') }}"
            class="nav-item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span>
                <span class="nav-text">Audit Logs</span>
            </a>
        @endif

        <div class="sidebar-bottom">
            <p>International Shipment Monitoring</p>
            <p>© {{ date('Y') }} CargoTrace</p>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ &nbsp; <span class="nav-text">Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <main class="main">

        <div class="topbar">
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

        @yield('content')

    </main>

</div>

@stack('scripts')

</body>
</html>
