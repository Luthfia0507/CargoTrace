
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .welcome {
        position:relative; overflow:hidden;
        background:linear-gradient(115deg,#52b9e9,#79cff0 58%,#a9d9ff);
        border-radius:23px; padding:29px 33px; min-height:155px;
        display:flex; align-items:center; justify-content:space-between;
        box-shadow:0 12px 28px rgba(66,165,215,.18); margin-bottom:30px;
    }
    .welcome h1 { color:white; font-size:29px; font-weight:900; margin-bottom:7px; }
    .welcome p { color:#e9f8ff; font-size:13px; font-weight:700; }
    .welcome-tag {
        background:white; color:#2997cc; border-radius:13px;
        padding:12px 18px; font-size:12px; font-weight:900; white-space:nowrap;
    }
    .welcome-decoration {
        position:absolute; right:210px; top:-65px; width:190px; height:190px;
        border-radius:50%; background:rgba(255,255,255,.13);
    }
    .section-heading {
        display:flex; justify-content:space-between; align-items:center; margin-bottom:17px;
    }
    .section-heading h3,.panel-title h3 {
        color:#193d59; font-size:17px; font-weight:900; margin:0;
    }
    .section-heading p { color:#829db1; font-size:11px; margin-top:3px; }
    .metrics {
        display:grid; grid-template-columns:repeat(4,1fr);
        gap:17px; margin-bottom:30px;
    }
    .metric-link { display:block; text-decoration:none; border-radius:19px; }
    .metric {
        padding:21px; border-radius:19px; transition:.2s ease;
        box-shadow:0 7px 22px rgba(56,106,143,.07); height:100%;
    }
    .metric-link:hover .metric {
        transform:translateY(-4px); box-shadow:0 12px 25px rgba(56,106,143,.12);
    }
    .metric-link:nth-child(1) .metric { background:#dff3ff; }
    .metric-link:nth-child(2) .metric { background:#e5e4ff; }
    .metric-link:nth-child(3) .metric { background:#def7ec; }
    .metric-link:nth-child(4) .metric { background:#fff0df; }
    .metric-top {
        display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;
    }
    .metric-label { color:#58778f; font-size:12px; font-weight:800; }
    .metric-icon {
        width:39px; height:39px; border-radius:12px;
        background:rgba(255,255,255,.75); display:grid; place-items:center; font-size:19px;
    }
    .metric h2 { color:#193d59; font-size:31px; font-weight:900; margin:0 0 4px; }
    .metric small { color:#7893a6; font-size:11px; font-weight:700; }
    .dashboard-grid {
        display:grid; grid-template-columns:minmax(0,1.5fr) minmax(280px,.8fr);
        gap:20px; margin-bottom:22px;
    }
    .panel {
        background:white; border:1px solid #e5eff7; border-radius:19px;
        padding:22px; box-shadow:0 8px 25px rgba(57,108,145,.055); min-width:0;
    }
    .panel-title {
        display:flex; justify-content:space-between; align-items:center;
        gap:10px; margin-bottom:20px;
    }
    .panel-title span { color:#829db1; font-size:11px; font-weight:700; }
    .map-legend { display:flex; flex-wrap:wrap; gap:14px; margin-top:14px; }
    .legend-item {
        display:flex; align-items:center; gap:6px;
        color:#7893a6; font-size:10px; font-weight:700;
    }
    .legend-dot { width:9px; height:9px; border-radius:50%; }
    #shipment-map {
        width:100%; height:390px; border-radius:14px; z-index:1; background:#edf6fb;
    }
    .map-empty,.chart-empty {
        display:none; text-align:center; color:#829db1; font-size:12px; padding:25px 10px;
    }
    .chart-container { position:relative; width:100%; height:280px; }
    .content-grid {
        display:grid; grid-template-columns:minmax(0,1.65fr) minmax(270px,.85fr);
        gap:20px; margin-top:22px;
    }
    .content-grid.customer-content-grid {
        grid-template-columns:1fr;
    }
    .table-wrap { width:100%; overflow-x:auto; }
    table { width:100%; border-collapse:collapse; white-space:nowrap; }
    th {
        background:#f2f9ff; color:#64849c; font-size:10px; text-align:left;
        padding:12px 11px; font-weight:900;
    }
    td {
        padding:14px 11px; border-bottom:1px solid #edf3f8;
        font-size:11px; font-weight:700; color:#55748a;
    }
    tr:hover td { background:#f7fbff; }
    .tracking { color:#218fc5; font-weight:900; text-decoration:none; }
    .tracking:hover { text-decoration:underline; }
    .status {
        display:inline-block; border-radius:20px; padding:6px 10px;
        font-size:9px; font-weight:900;
    }
    .status.in_transit { background:#d9f2ff; color:#188dc7; }
    .status.picked_up { background:#e0edff; color:#477ac0; }
    .status.delivered { background:#d9f6e9; color:#278a69; }
    .status.delayed { background:#ffe5d6; color:#c87540; }
    .status.booked { background:#e9e5ff; color:#7163bc; }
    .status.pending,.status.created { background:#edf1f5; color:#73899b; }
    .status.cancelled { background:#ffe4e7; color:#bd5869; }
    .status.exception { background:#ffe5d8; color:#c76d4c; }
    .empty-state { text-align:center; padding:30px 10px; color:#829db1; font-size:12px; }
    .exception-link { display:block; text-decoration:none; }
    .exception-item {
        padding:15px 0; border-bottom:1px solid #edf2f7; transition:.2s;
    }
    .exception-link:last-child .exception-item { border-bottom:none; }
    .exception-link:hover .exception-item { background:#f7fbff; }
    .exception-top {
        display:flex; justify-content:space-between; align-items:center;
        gap:8px; margin-bottom:7px;
    }
    .exception-name { color:#193d59; font-size:12px; font-weight:900; }
    .severity {
        background:#ffe5d8; color:#c76d4c; padding:5px 9px;
        border-radius:20px; font-size:9px; font-weight:900;
    }
    .exception-item p { color:#8299aa; font-size:11px; line-height:1.6; margin-bottom:0; }
    .exception-item small {
        display:block; color:#2997cc; font-size:10px; font-weight:900; margin-top:7px;
    }
    .footer-note {
        text-align:center; color:#8aa5b9; font-size:10px;
        font-weight:700; margin-top:28px;
    }
    .leaflet-popup-content { font-size:11px; color:#55748a; line-height:1.7; }
    .leaflet-popup-content strong { color:#193d59; }
    .map-detail-link { color:#218fc5; font-weight:900; text-decoration:none; }
    .map-detail-link:hover { text-decoration:underline; }
    .chart-click-hint { color:#829db1; font-size:10px; margin-top:-10px; margin-bottom:12px; }

    @media(max-width:1100px) {
        .metrics { grid-template-columns:repeat(2,1fr); }
        .dashboard-grid,.content-grid { grid-template-columns:1fr; }
    }
    @media(max-width:700px) {
        .welcome {
            padding:23px; align-items:flex-start; flex-direction:column; gap:15px;
        }
        .welcome h1 { font-size:23px; }
        .welcome-decoration { display:none; }
        .metrics { gap:10px; }
        .metric { padding:15px; }
        .metric h2 { font-size:25px; }
        .panel { padding:16px; }
        #shipment-map { height:300px; }
    }
</style>

@php
    $isCustomer = auth()->user()->role?->name === 'customer';
@endphp

{{-- SAMBUTAN --}}
<section class="welcome">
    <div class="welcome-decoration"></div>
    <div>
        <h1>Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
        <p>
            @if($isCustomer)
                Pantau status dan perjalanan pengiriman Anda dengan mudah.
            @else
                Pantau seluruh pengiriman dan pastikan setiap barang sampai ke tujuan.
            @endif
        </p>
    </div>
    <div class="welcome-tag">🌤 Ringkasan CargoTrace</div>
</section>

{{-- RINGKASAN --}}
<div class="section-heading">
    <div>
        <h3>Ringkasan Pengiriman</h3>
    </div>
</div>

<section class="metrics">

    <a href="{{ route('shipments.index') }}" class="metric-link">
        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Total Pengiriman</span>
                <div class="metric-icon">📦</div>
            </div>
            <h2>{{ number_format($totalShipments ?? 0) }}</h2>
            <small>
                {{ $isCustomer ? 'Total pengiriman Anda' : 'Seluruh pengiriman terdaftar' }}
            </small>
        </div>
    </a>

    <a href="{{ route('shipments.index', ['dashboard_filter' => 'in_transit']) }}" class="metric-link">
        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Dalam Perjalanan</span>
                <div class="metric-icon">🚢</div>
            </div>
            <h2>{{ number_format($inTransitShipments ?? 0) }}</h2>
            <small>Pengiriman yang sedang berlangsung</small>
        </div>
    </a>

    <a href="{{ route('shipments.index', ['status' => 'DELIVERED']) }}" class="metric-link">
        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Telah Diterima</span>
                <div class="metric-icon">✅</div>
            </div>
            <h2>{{ number_format($deliveredShipments ?? 0) }}</h2>
            <small>Pengiriman berhasil sampai tujuan</small>
        </div>
    </a>

    <a href="{{ route('shipments.index', ['dashboard_filter' => 'delayed']) }}" class="metric-link">
        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Terlambat / Bermasalah</span>
                <div class="metric-icon">⚠️</div>
            </div>
            <h2>{{ number_format($delayedShipments ?? 0) }}</h2>
            <small>
                @if($isCustomer)
                    Status pengiriman Anda
                @else
                    {{ number_format($openExceptions ?? 0) }} kendala yang belum diselesaikan
                @endif
            </small>
        </div>
    </a>

</section>

{{-- PETA DAN GRAFIK STATUS --}}
<section class="dashboard-grid">

    <div class="panel">
        <div class="panel-title">
            <div>
                <h3>Peta Pengiriman</h3>
                <span>Lokasi dan tahapan perjalanan barang</span>
            </div>
            <span>🌍 CargoTrace Map</span>
        </div>

        <div id="shipment-map"></div>
        <div id="map-empty" class="map-empty">
            Belum ada data lokasi pengiriman yang memiliki koordinat.
        </div>

        <div class="map-legend">
            <div class="legend-item">
                <span class="legend-dot" style="background:#2997cc"></span>
                Lokasi perjalanan
            </div>
            <div class="legend-item">
                <span class="legend-dot" style="background:#36b58a"></span>
                Tujuan / titik akhir
            </div>
            <div class="legend-item">
                <span style="width:19px;height:3px;background:#52b9e9;border-radius:3px"></span>
                Jalur pengiriman
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-title">
            <div>
                <h3>Status Pengiriman</h3>
                <span>Perbandingan status pengiriman</span>
            </div>
        </div>

        <div class="chart-container" id="status-chart-container">
            <canvas id="statusChart"></canvas>
        </div>
        <div id="status-chart-empty" class="chart-empty">
            Belum ada data untuk ditampilkan.
        </div>
    </div>

</section>

{{-- GRAFIK TREN ENAM BULAN --}}
<section class="panel" style="margin-top:22px">
    <div class="panel-title">
        <div>
            <h3>Tren Pengiriman</h3>
            <span>Jumlah pengiriman selama enam bulan terakhir</span>
        </div>
        <span>📈 Statistik Bulanan</span>
    </div>

    <div class="chart-container" style="height:280px">
        <canvas id="monthlyChart"></canvas>
    </div>
</section>

{{-- PENGIRIMAN TERBARU DAN KENDALA --}}
<section class="content-grid {{ $isCustomer ? 'customer-content-grid' : '' }}">

    <div class="panel">
        <div class="panel-title">
            <h3>Pengiriman Terbaru</h3>
            <a href="{{ route('shipments.index') }}" class="tracking">Lihat semua</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NOMOR PELACAKAN</th>
                        <th>TUJUAN</th>
                        <th>PERUSAHAAN PENGIRIMAN</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentShipments ?? [] as $shipment)
                        @php
                            $rawStatus = strtolower(str_replace(' ', '_', $shipment->status ?? 'pending'));

                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'created' => 'Dibuat',
                                'booked' => 'Dipesan',
                                'picked_up' => 'Diambil',
                                'in_transit' => 'Dalam Perjalanan',
                                'delivered' => 'Terkirim',
                                'delayed' => 'Terlambat',
                                'cancelled' => 'Dibatalkan',
                                'exception' => 'Bermasalah',
                            ];

                            $displayStatus = $statusLabels[$rawStatus]
                                ?? ucwords(str_replace('_', ' ', $shipment->status ?? 'Pending'));
                        @endphp

                        <tr>
                            <td>
                                <a class="tracking" href="{{ route('shipments.show', $shipment->id) }}">
                                    {{ $shipment->tracking_number }}
                                </a>
                            </td>
                            <td>{{ $shipment->destination->name ?? '-' }}</td>
                            <td>{{ $shipment->carrier->name ?? '-' }}</td>
                            <td>
                                <span class="status {{ $rawStatus }}">
                                    {{ $displayStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada data pengiriman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(!$isCustomer)
        {{-- KENDALA --}}
        <div class="panel">
            <div class="panel-title">
                <h3>Perlu Perhatian</h3>
                <a href="{{ route('exceptions.index') }}" class="tracking">Lihat semua</a>
            </div>

            @forelse($latestExceptions ?? [] as $exception)
                <a
                    href="{{ route('shipments.show', $exception->shipment_id) }}"
                    class="exception-link"
                >
                    <div class="exception-item">
                        <div class="exception-top">
                            <span class="exception-name">
                                {{ ucwords(str_replace('_', ' ', $exception->type)) }}
                            </span>

                            <span class="severity">
                                @php
                                    $severityLabels = [
                                        'low' => 'Rendah',
                                        'medium' => 'Sedang',
                                        'high' => 'Tinggi',
                                        'critical' => 'Kritis',
                                    ];
                                @endphp

                                {{ $severityLabels[strtolower($exception->severity ?? 'medium')] ?? ucfirst($exception->severity ?? 'medium') }}
                            </span>
                        </div>

                        <p>{{ $exception->description }}</p>

                        <small>
                            Nomor Pelacakan:
                            {{ $exception->shipment->tracking_number ?? '-' }}
                            · Lihat detail
                        </small>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <div style="font-size:30px;margin-bottom:8px">🎉</div>
                    Tidak ada kendala pengiriman saat ini.
                </div>
            @endforelse
        </div>
    @endif

</section>

<div class="footer-note">
    CargoTrace — Sistem Informasi Pemantauan Pengiriman Internasional
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const shipmentData = @json($mapShipments ?? []);

    const statusLabels = @json($chartStatusLabels ?? []);
    const statusValues = @json($chartStatusValues ?? []);
    const statusKeys = @json($chartStatusKeys ?? []);

    const monthlyLabels = @json($monthlyLabels ?? []);
    const monthlyValues = @json($monthlyValues ?? []);
    const monthlyKeys = @json($monthlyKeys ?? []);

    const shipmentBaseUrl = @json(url('/shipments'));

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | PETA PENGIRIMAN
    |--------------------------------------------------------------------------
    */

    const map = L.map('shipment-map', {
        scrollWheelZoom: false
    }).setView([-2.5, 118], 4);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    const allCoordinates = [];

    const normalIcon = L.divIcon({
        className: '',
        html: `<div style="width:13px;height:13px;background:#2997cc;border:3px solid white;border-radius:50%;box-shadow:0 2px 7px rgba(0,0,0,.25)"></div>`,
        iconSize: [13, 13],
        iconAnchor: [6, 6]
    });

    const destinationIcon = L.divIcon({
        className: '',
        html: `<div style="width:15px;height:15px;background:#36b58a;border:3px solid white;border-radius:50%;box-shadow:0 2px 7px rgba(0,0,0,.25)"></div>`,
        iconSize: [15, 15],
        iconAnchor: [7, 7]
    });

    shipmentData.forEach(function (shipment) {

        const points = shipment.points || [];

        if (points.length === 0) return;

        const routeCoordinates = points.map(function (point) {
            return [Number(point.latitude), Number(point.longitude)];
        });

        routeCoordinates.forEach(function (coordinate) {
            allCoordinates.push(coordinate);
        });

        if (routeCoordinates.length > 1) {
            L.polyline(routeCoordinates, {
                color: '#52b9e9',
                weight: 3,
                opacity: 0.75,
                lineCap: 'round'
            }).addTo(map);
        }

        points.forEach(function (point, index) {

            const isLast = index === points.length - 1;
            const marker = L.marker(
                [point.latitude, point.longitude],
                { icon: isLast ? destinationIcon : normalIcon }
            ).addTo(map);

            const detailUrl = shipment.id
                ? shipmentBaseUrl + '/' + encodeURIComponent(shipment.id)
                : null;

            marker.bindPopup(`
                <strong>${escapeHtml(point.name || 'Lokasi')}</strong><br>
                ${escapeHtml(point.city || '')}<br>
                <span>Nomor Pelacakan:</span><br>
                <strong>${escapeHtml(shipment.tracking_number || '-')}</strong><br>
                ${
                    detailUrl
                        ? `<a class="map-detail-link" href="${detailUrl}">Lihat detail pengiriman</a>`
                        : `<span>Detail pengiriman belum tersedia</span>`
                }
            `);
        });
    });

    if (allCoordinates.length > 0) {
        map.fitBounds(allCoordinates, {
            padding: [35, 35],
            maxZoom: 8
        });
    } else {
        document.getElementById('map-empty').style.display = 'block';
    }

    /*
    |--------------------------------------------------------------------------
    | GRAFIK DONAT STATUS
    |--------------------------------------------------------------------------
    */

    if (statusValues.length > 0 && statusValues.some(value => value > 0)) {

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',

            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: [
                        '#52b9e9',
                        '#9187df',
                        '#36b58a',
                        '#f2a66d',
                        '#b8c9d8',
                        '#e6c66e',
                        '#e58b9a',
                        '#7eadd8',
                        '#c48fdb'
                    ],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                onClick: function (event, elements) {
                    if (!elements.length) return;

                    const index = elements[0].index;
                    const status = statusKeys[index];

                    if (status) {
                        window.location.href = shipmentBaseUrl
                            + '?status=' + encodeURIComponent(status);
                    }
                },

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#7893a6',
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 16,
                            font: { size: 10, weight: '600' }
                        }
                    }
                }
            }
        });

    } else {
        document.getElementById('status-chart-container').style.display = 'none';
        document.getElementById('status-chart-empty').style.display = 'block';
    }

    /*
    |--------------------------------------------------------------------------
    | GRAFIK TREN ENAM BULAN
    |--------------------------------------------------------------------------
    */

    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',

        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Jumlah Pengiriman',
                data: monthlyValues,
                borderColor: '#2997cc',
                backgroundColor: 'rgba(82,185,233,.15)',
                borderWidth: 3,
                fill: true,
                tension: 0.38,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2997cc',
                pointBorderWidth: 3
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: true,
                mode: 'nearest'
            },

            onClick: function (event, elements) {
                if (!elements.length) return;

                const index = elements[0].index;
                const month = monthlyKeys[index];

                if (month) {
                    window.location.href = shipmentBaseUrl
                        + '?month=' + encodeURIComponent(month);
                }
            },

            plugins: {
                legend: { display: false }
            },

            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#829db1',
                        font: { size: 10 }
                    }
                },

                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#829db1',
                        font: { size: 10 }
                    },
                    grid: { color: '#edf3f8' }
                }
            }
        }
    });

});
</script>

@endsection
