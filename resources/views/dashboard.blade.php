
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace | Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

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
            box-shadow: 0 5px 15px rgba(42, 139, 190, .12);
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

        /* MAIN */
        .main {
            width: calc(100% - 250px);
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

        /* WELCOME */
        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #52b9e9, #79cff0 58%, #a9d9ff);
            border-radius: 23px;
            padding: 29px 33px;
            min-height: 155px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 12px 28px rgba(66,165,215,.18);
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: white;
            font-size: 29px;
            font-weight: 900;
            margin-bottom: 7px;
        }

        .welcome p {
            color: #e9f8ff;
            font-size: 13px;
            font-weight: 700;
        }

        .welcome-tag {
            background: white;
            color: #2997cc;
            border-radius: 13px;
            padding: 12px 18px;
            font-size: 12px;
            font-weight: 900;
            box-shadow: 0 5px 15px rgba(30,100,145,.1);
            white-space: nowrap;
        }

        .welcome-decoration {
            position: absolute;
            right: 210px;
            top: -65px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255,255,255,.13);
        }

        /* SECTION */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h3,
        .panel-title h3 {
            color: var(--navy);
            font-size: 17px;
            font-weight: 900;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        /* METRICS */
        .metrics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 30px;
        }

        .metric {
            padding: 21px;
            border-radius: 19px;
            border: none;
            transition: .2s ease;
            box-shadow: 0 7px 22px rgba(56,106,143,.07);
        }

        .metric:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(56,106,143,.12);
        }

        .metric:nth-child(1) { background: #dff3ff; }
        .metric:nth-child(2) { background: #e5e4ff; }
        .metric:nth-child(3) { background: #def7ec; }
        .metric:nth-child(4) { background: #fff0df; }

        .metric-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .metric-label {
            color: #58778f;
            font-size: 12px;
            font-weight: 800;
        }

        .metric-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: rgba(255,255,255,.75);
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .metric h2 {
            color: var(--navy);
            font-size: 31px;
            font-weight: 900;
        }

        .metric small {
            color: #7893a6;
            font-size: 11px;
            font-weight: 700;
        }

        /* PANELS */
        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(270px, .85fr);
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e5eff7;
            border-radius: 19px;
            padding: 22px;
            box-shadow: 0 8px 25px rgba(57,108,145,.055);
            min-width: 0;
        }

        .panel-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .panel-title span {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            background: #f2f9ff;
            color: #64849c;
            font-size: 10px;
            text-align: left;
            padding: 12px 11px;
            font-weight: 900;
        }

        td {
            padding: 14px 11px;
            border-bottom: 1px solid #edf3f8;
            font-size: 11px;
            font-weight: 700;
            color: #55748a;
        }

        tr:hover td {
            background: #f7fbff;
        }

        .tracking {
            color: #218fc5;
            font-weight: 900;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 6px 10px;
            font-size: 9px;
            font-weight: 900;
        }

        .status.in_transit { background: #d9f2ff; color: #188dc7; }
        .status.delivered { background: #d9f6e9; color: #278a69; }
        .status.delayed { background: #ffe5d6; color: #c87540; }
        .status.booked { background: #e9e5ff; color: #7163bc; }
        .status.pending { background: #edf1f5; color: #73899b; }
        .status.created { background: #edf1f5; color: #73899b; }

        .empty-state {
            text-align: center;
            padding: 30px 10px;
            color: var(--muted);
            font-size: 12px;
        }

        /* EXCEPTIONS */
        .exception-item {
            padding: 15px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .exception-item:last-child {
            border-bottom: none;
        }

        .exception-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 7px;
        }

        .exception-name {
            color: var(--navy);
            font-size: 12px;
            font-weight: 900;
        }

        .severity {
            background: #ffe5d8;
            color: #c76d4c;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 900;
        }

        .exception-item p {
            color: #8299aa;
            font-size: 11px;
            line-height: 1.6;
        }

        .exception-item small {
            display: block;
            color: #2997cc;
            font-size: 10px;
            font-weight: 900;
            margin-top: 7px;
        }

        .footer-note {
            text-align: center;
            color: #8aa5b9;
            font-size: 10px;
            font-weight: 700;
            margin-top: 28px;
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

        @media (max-width: 1100px) {
            .metrics {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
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

            .nav-item {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                width: calc(100% - 75px);
                margin-left: 75px;
                padding: 20px 14px;
            }

            .welcome {
                padding: 23px;
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .welcome-decoration {
                display: none;
            }

            .metrics {
                gap: 10px;
            }

            .metric {
                padding: 15px;
            }

            .metric h2 {
                font-size: 25px;
            }

            .topbar {
                gap: 10px;
            }

            .demo-label {
                font-size: 9px;
            }
        }
    </style>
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

        <div class="menu-label">MAIN MENU</div>

        <a href="{{ route('dashboard') }}" class="nav-item active">
            <span class="nav-icon">▦</span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ route('shipments.index') }}" class="nav-item">
            <span class="nav-icon">📦</span>
            <span class="nav-text">Shipments</span>
        </a>

        <div class="nav-item">
            <span class="nav-icon">📍</span>
            <span class="nav-text">Tracking</span>
        </div>

        <div class="nav-item">
            <span class="nav-icon">⚠️</span>
            <span class="nav-text">Exceptions</span>
        </div>

        <div class="menu-label" style="margin-top: 30px;">MANAGEMENT</div>

        <div class="nav-item">
            <span class="nav-icon">🚢</span>
            <span class="nav-text">Carriers</span>
        </div>

        <div class="nav-item">
            <span class="nav-icon">🌍</span>
            <span class="nav-text">Locations</span>
        </div>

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
                Workspace &nbsp;/&nbsp; <strong>Dashboard</strong>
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

        <section class="welcome">
            <div class="welcome-decoration"></div>

            <div>
                <h1>Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p>Monitor your shipments and keep every delivery on track.</p>
            </div>

            <div class="welcome-tag">
                🌤 CargoTrace Overview
            </div>
        </section>

        <div class="section-heading">
            <div>
                <h3>Shipment Overview</h3>
                <p>Summary of your shipment activities</p>
            </div>
        </div>

        <section class="metrics">

            <div class="metric">
                <div class="metric-top">
                    <span class="metric-label">Total Shipments</span>
                    <div class="metric-icon">📦</div>
                </div>
                <h2>{{ number_format($totalShipments ?? 0) }}</h2>
                <small>All registered shipments</small>
            </div>

            <div class="metric">
                <div class="metric-top">
                    <span class="metric-label">In Transit</span>
                    <div class="metric-icon">🚢</div>
                </div>
                <h2>{{ number_format($inTransitShipments ?? 0) }}</h2>
                <small>Currently on the way</small>
            </div>

            <div class="metric">
                <div class="metric-top">
                    <span class="metric-label">Delivered</span>
                    <div class="metric-icon">✅</div>
                </div>
                <h2>{{ number_format($deliveredShipments ?? 0) }}</h2>
                <small>Successfully delivered</small>
            </div>

            <div class="metric">
                <div class="metric-top">
                    <span class="metric-label">Delayed / Exceptions</span>
                    <div class="metric-icon">⚠️</div>
                </div>
                <h2>{{ number_format($delayedShipments ?? 0) }}</h2>
                <small>{{ number_format($openExceptions ?? 0) }} open exceptions</small>
            </div>

        </section>

        <section class="content-grid">

            <div class="panel">
                <div class="panel-title">
                    <h3>Recent Shipments</h3>
                    <span>Latest activity</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>TRACKING NUMBER</th>
                                <th>DESTINATION</th>
                                <th>CARRIER</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentShipments ?? [] as $shipment)
                                <tr>
                                    <td class="tracking">
                                        {{ $shipment->tracking_number }}
                                    </td>

                                    <td>
                                        {{ $shipment->destination->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $shipment->carrier->name ?? '-' }}
                                    </td>

                                    <td>
                                        @php
                                            $status = strtolower(str_replace(' ', '_', $shipment->status ?? 'pending'));
                                        @endphp

                                        <span class="status {{ $status }}">
                                            {{ ucwords(str_replace('_', ' ', $shipment->status ?? 'Pending')) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        No shipment data available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">
                    <h3>Attention Needed</h3>
                    <span>Open issues</span>
                </div>

                @forelse($latestExceptions ?? [] as $exception)
                    <div class="exception-item">
                        <div class="exception-top">
                            <span class="exception-name">
                                {{ ucwords(str_replace('_', ' ', $exception->type)) }}
                            </span>

                            <span class="severity">
                                {{ strtoupper($exception->severity ?? 'medium') }}
                            </span>
                        </div>

                        <p>
                            {{ $exception->description }}
                        </p>

                        <small>
                            {{ $exception->shipment->tracking_number ?? 'Shipment' }}
                        </small>
                    </div>
                @empty
                    <div class="empty-state">
                        <div style="font-size: 30px; margin-bottom: 8px;">🎉</div>
                        No open exceptions at the moment.
                    </div>
                @endforelse

            </div>

        </section>

        <div class="footer-note">
            CargoTrace — International Shipment Visibility System
        </div>

    </main>
</div>

</body>
</html>
