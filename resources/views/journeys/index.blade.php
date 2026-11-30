
@extends('layouts.app')

@section('title', 'Shipment Journey')
@section('page-heading', 'Shipment Journey')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .journey-page { color: #263b50; }
    .journey-header {
        display:flex; justify-content:space-between; align-items:center;
        flex-wrap:wrap; gap:15px; margin-bottom:22px;
    }
    .journey-header h2 { margin:0 0 6px; color:#244b70; }
    .journey-muted { color:#71869a; font-size:13px; }
    .journey-card {
        background:#fff; border:1px solid #dceaf5; border-radius:14px;
        padding:22px; margin-bottom:20px;
        box-shadow:0 4px 15px rgba(60,120,160,.05);
    }
    .journey-card h3 { margin:0 0 18px; color:#315c7e; }
    .journey-button {
        border:0; border-radius:8px; padding:11px 17px;
        background:#64afe0; color:white; font-weight:600;
        cursor:pointer; text-decoration:none;
    }
    .journey-button:hover { background:#428fc4; }
    .journey-cancel { color:#61798d; text-decoration:none; font-size:14px; }
    .journey-alert {
        padding:12px 15px; border-radius:9px; margin-bottom:18px;
        background:#e8f7ef; color:#28744e;
    }
    .journey-map {
        width:100%; height:390px; border-radius:12px;
        border:1px solid #dceaf5; z-index:1;
    }
    .map-note { font-size:12px; color:#71869a; margin-top:12px; line-height:1.7; }
    .map-info {
        background:#f0f8fe; border:1px solid #dcecf8; border-radius:9px;
        padding:12px 15px; margin-top:14px; color:#52748e;
        font-size:12px; line-height:1.7;
    }
    .map-legend {
        display:flex; flex-wrap:wrap; gap:18px; margin-top:14px;
        font-size:12px; color:#58778f;
    }
    .map-legend span { display:flex; align-items:center; gap:7px; }
    .map-dot {
        width:10px; height:10px; display:inline-block; border-radius:50%;
    }
    .map-origin { background:#35a879; }
    .map-destination { background:#e17b70; }
    .map-transit { background:#64afe0; }
    .map-route {
        width:20px; height:3px; display:inline-block; border-radius:3px;
    }
    .route-land { background:#399bd0; }
    .route-sea { background:#20a6a0; }
    .route-air { background:#9574ce; }
    .mode-badge, .journey-status {
        display:inline-block; padding:5px 9px; border-radius:20px;
        font-size:11px; font-weight:700;
    }
    .mode-land { background:#e5f3fc; color:#368bc2; }
    .mode-sea { background:#e1f6f3; color:#168e85; }
    .mode-air { background:#f0eafd; color:#8260ba; }
    .journey-status { background:#eaf3fb; color:#477da8; }
    .status-in_transit { background:#e1f3ff; color:#287eb6; }
    .status-completed { background:#e4f6ed; color:#27845a; }
    .status-delayed { background:#fff0e8; color:#c56a3b; }
    .journey-table-wrap { overflow-x:auto; }
    .journey-table { width:100%; border-collapse:collapse; min-width:760px; }
    .journey-table th, .journey-table td {
        padding:13px 12px; border-bottom:1px solid #e8f0f6;
        text-align:left; font-size:13px;
    }
    .journey-table th { color:#63809a; background:#f3f9fd; font-weight:700; }
    .journey-table td { color:#3e586e; }
    .journey-actions { display:flex; align-items:center; gap:10px; }
    .journey-edit-link { color:#368bc2; text-decoration:none; font-weight:600; }
    .journey-delete-button {
        border:0; background:none; color:#d16d6d;
        cursor:pointer; font-weight:600; padding:0;
    }
    .journey-empty, .route-empty {
        text-align:center; color:#8296a8; padding:25px 10px;
        background:#f7fbff; border-radius:10px;
    }
    .route-timeline { position:relative; padding:5px 0 5px 12px; }
    .route-stop { position:relative; display:flex; gap:15px; padding-bottom:25px; }
    .route-stop:last-child { padding-bottom:0; }
    .route-stop-indicator {
        width:15px; height:15px; min-width:15px; border-radius:50%;
        background:#64afe0; border:3px solid #e5f3fc;
        margin-top:3px; position:relative; z-index:2;
    }
    .route-stop.start .route-stop-indicator {
        background:#35a879; border-color:#e3f6ed;
    }
    .route-stop.end .route-stop-indicator {
        background:#e17b70; border-color:#fff0ed;
    }
    .route-stop:not(:last-child)::after {
        content:''; position:absolute; left:7px; top:19px;
        bottom:0; width:2px; background:#d7eaf7;
    }
    .route-stop-content { flex:1; min-width:0; }
    .route-stop-content strong { color:#315c7e; font-size:14px; }
    .route-stop-location { color:#8296a8; font-size:12px; margin-top:4px; }
    .route-stop-detail {
        margin-top:9px; padding:10px 12px; background:#f5faff;
        border:1px solid #e3eff8; border-radius:9px;
        font-size:12px; color:#58778f; line-height:1.8;
    }
    .route-stop-detail span { margin-right:12px; }
    @media(max-width:700px) {
        .journey-card { padding:16px; }
        .journey-map { height:300px; }
    }
</style>

<div class="journey-page">

    <div class="journey-header">
        <div>
            <h2>Shipment Journey</h2>
            <div class="journey-muted">
                Tracking Number:
                <strong>{{ $shipment->tracking_number }}</strong>
            </div>
        </div>

        <a href="{{ route('shipments.show', $shipment) }}" class="journey-cancel">
            ← Kembali ke Detail Shipment
        </a>
    </div>

    @if(session('success'))
        <div class="journey-alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="journey-alert" style="background:#fff0ed;color:#b94e43;">
            Periksa kembali data yang dimasukkan. Ada bagian yang belum valid.
        </div>
    @endif

    {{-- PETA RUTE UTAMA DAN TRANSIT --}}
    <div class="journey-card">
        <h3>Shipment Route Map</h3>

        <div id="journeyMap" class="journey-map"></div>

        <div class="map-legend">
            <span><i class="map-dot map-origin"></i> Origin Shipment</span>
            <span><i class="map-dot map-transit"></i> Lokasi Transit</span>
            <span><i class="map-dot map-destination"></i> Destination Shipment</span>
            <span><i class="map-route route-land"></i> Darat</span>
            <span><i class="map-route route-sea"></i> Laut</span>
            <span><i class="map-route route-air"></i> Udara</span>
        </div>

        <div class="map-info">
            <strong>Moda Transportasi Shipment:</strong>
            <span id="transportModeLabel">Memuat...</span>
            <br>
            <span id="routeStatus">Sedang menyiapkan tampilan rute...</span>
        </div>

        <p class="map-note">
            Rute utama selalu menggunakan Origin dan Destination pada data Shipment.
            Tahapan Journey hanya digunakan untuk menambahkan lokasi transit.
            Rute darat menggunakan layanan OSRM, rute udara menggunakan perkiraan
            great-circle, dan rute laut menggunakan koridor perkiraan, bukan jalur
            pelayaran aktual.
        </p>
    </div>

    {{-- DETAIL JALUR --}}
    <div class="journey-card">
        <h3>Detail Jalur yang Dilewati</h3>

        <p class="journey-muted" style="margin-top:-10px;margin-bottom:22px;">
            Rute utama shipment ditampilkan otomatis. Tahapan tambahan menjadi
            informasi lokasi transit selama perjalanan.
        </p>

        @php
            $routeStops = [];
            $lastStopId = null;

            $modeLabels = [
                'land' => 'Darat',
                'sea' => 'Laut',
                'air' => 'Udara',
            ];

            // Titik awal selalu berasal dari Shipment.
            if ($routeOrigin) {
                $routeStops[] = [
                    'id' => $routeOrigin->id,
                    'name' => $routeOrigin->name,
                    'city' => $routeOrigin->city,
                    'country' => $routeOrigin->country,
                    'type' => 'start',
                    'leg' => null,
                ];

                $lastStopId = $routeOrigin->id;
            }

            // Masukkan titik transit dari data Journey.
            foreach ($legs as $leg) {
                $legOriginId = $leg->origin_location_id;
                $legDestinationId = $leg->destination_location_id;

                // Jika asal tahapan bukan lokasi terakhir, tampilkan sebagai titik
                // perjalanan tambahan agar urutan lokasi tetap terbaca.
                if ($legOriginId != $lastStopId &&
                    (!$routeOrigin || $legOriginId != $routeOrigin->id) &&
                    (!$routeDestination || $legOriginId != $routeDestination->id)) {

                    $routeStops[] = [
                        'id' => $legOriginId,
                        'name' => $leg->origin_name,
                        'city' => $leg->origin_city,
                        'country' => $leg->origin_country,
                        'type' => 'transit',
                        'leg' => null,
                    ];

                    $lastStopId = $legOriginId;
                }

                // Jangan menggandakan titik tujuan utama sebagai titik transit.
                if ((!$routeDestination || $legDestinationId != $routeDestination->id)
                    && $legDestinationId != $lastStopId) {

                    $routeStops[] = [
                        'id' => $legDestinationId,
                        'name' => $leg->destination_name,
                        'city' => $leg->destination_city,
                        'country' => $leg->destination_country,
                        'type' => 'transit',
                        'leg' => $leg,
                    ];

                    $lastStopId = $legDestinationId;
                }
            }

            // Titik akhir selalu berasal dari Shipment.
            if ($routeDestination && $routeDestination->id != $lastStopId) {
                $routeStops[] = [
                    'id' => $routeDestination->id,
                    'name' => $routeDestination->name,
                    'city' => $routeDestination->city,
                    'country' => $routeDestination->country,
                    'type' => 'end',
                    'leg' => null,
                ];
            } elseif ($routeDestination && count($routeStops) === 1) {
                $routeStops[] = [
                    'id' => $routeDestination->id,
                    'name' => $routeDestination->name,
                    'city' => $routeDestination->city,
                    'country' => $routeDestination->country,
                    'type' => 'end',
                    'leg' => null,
                ];
            }

            // Pastikan penanda awal dan akhir tetap benar.
            if (count($routeStops) > 1) {
                $routeStops[0]['type'] = 'start';
                $lastIndex = count($routeStops) - 1;
                $routeStops[$lastIndex]['type'] = 'end';
            }
        @endphp

        @if(!$routeOrigin || !$routeDestination)
            <div class="route-empty">
                Data lokasi Origin atau Destination pada Shipment belum lengkap.
                Periksa kembali detail Shipment.
            </div>
        @else
            <div class="route-timeline">
                @foreach($routeStops as $index => $stop)
                    <div class="route-stop {{ $stop['type'] }}">
                        <div class="route-stop-indicator"></div>

                        <div class="route-stop-content">
                            <strong>{{ $stop['name'] }}</strong>

                            <div class="route-stop-location">
                                {{ $stop['city'] ? $stop['city'] . ', ' : '' }}
                                {{ $stop['country'] }}
                            </div>

                            <div class="journey-muted" style="margin-top:7px;">
                                @if($stop['type'] === 'start')
                                    <span class="mode-badge mode-land">Origin Shipment</span>
                                @elseif($stop['type'] === 'end')
                                    <span class="journey-status status-completed">Destination Shipment</span>
                                @else
                                    <span class="mode-badge mode-sea">Lokasi Transit</span>
                                @endif
                            </div>

                            @if($stop['leg'])
                                @php
                                    $currentLeg = $stop['leg'];
                                    $currentMode = strtolower($currentLeg->transport_mode ?? '');
                                @endphp

                                <div class="route-stop-detail">
                                    <span><strong>Tahap:</strong> {{ $currentLeg->sequence }}</span>
                                    <span>
                                        <strong>Moda:</strong>
                                        {{ $modeLabels[$currentMode] ?? ucfirst($currentMode) }}
                                    </span>
                                    <br>
                                    <span>
                                        <strong>Carrier:</strong>
                                        {{ $currentLeg->carrier_name ?? 'Belum ditentukan' }}
                                    </span>
                                    <span>
                                        <strong>Status:</strong>
                                        {{ ucwords(str_replace('_', ' ', $currentLeg->status)) }}
                                    </span>
                                    <br>
                                    <span>
                                        <strong>Berangkat:</strong>
                                        {{ $currentLeg->scheduled_departure_at
                                            ? \Illuminate\Support\Carbon::parse($currentLeg->scheduled_departure_at)->format('d M Y, H:i')
                                            : 'Belum dijadwalkan' }}
                                    </span>
                                    <br>
                                    <span>
                                        <strong>Tiba:</strong>
                                        {{ $currentLeg->scheduled_arrival_at
                                            ? \Illuminate\Support\Carbon::parse($currentLeg->scheduled_arrival_at)->format('d M Y, H:i')
                                            : 'Belum dijadwalkan' }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="map-info">
                <strong>Jumlah lokasi pada rute:</strong>
                {{ count($routeStops) }} lokasi.
                <br>
                Origin dan Destination diambil dari data utama Shipment.
                Lokasi transit diambil dari tahapan Journey yang ditambahkan operator.
            </div>
        @endif
    </div>

    {{-- FORM TAMBAH TAHAPAN --}}
    <div class="journey-card">
        <h3>Tambah Tahapan Perjalanan / Transit</h3>

        @php
            $nextSequence = ($legs->max('sequence') ?? 0) + 1;
        @endphp

        @include('journeys._form', [
            'action' => route('shipments.journey.store', $shipment),
            'editing' => false,
            'leg' => null,
            'nextSequence' => $nextSequence,
            'shipment' => $shipment,
            'locations' => $locations,
            'carriers' => $carriers
        ])
    </div>

    {{-- DAFTAR TAHAPAN --}}
    <div class="journey-card">
        <h3>Daftar Tahapan Perjalanan</h3>

        @if($legs->isEmpty())
            <div class="journey-empty">
                Belum ada lokasi transit tambahan.
                Rute utama Shipment tetap ditampilkan pada peta dan detail jalur.
            </div>
        @else
            <div class="journey-table-wrap">
                <table class="journey-table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Moda</th>
                            <th>Rute Tahapan</th>
                            <th>Carrier</th>
                            <th>Status</th>
                            <th>Jadwal Berangkat</th>
                            <th>Jadwal Tiba</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($legs as $leg)
                            <tr>
                                <td>{{ $leg->sequence }}</td>
                                <td>
                                    @php
                                        $modeLabels = [
                                            'land' => 'Darat',
                                            'sea' => 'Laut',
                                            'air' => 'Udara',
                                        ];
                                    @endphp
                                    <span class="mode-badge mode-{{ $leg->transport_mode }}">
                                        {{ $modeLabels[$leg->transport_mode] ?? ucfirst($leg->transport_mode ?? '-') }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $leg->origin_name }}</strong>
                                    <div class="journey-muted">
                                        {{ $leg->origin_city ? $leg->origin_city . ', ' : '' }}{{ $leg->origin_country }}
                                    </div>
                                    <div style="color:#80a9c8;margin:5px 0;">↓</div>
                                    <strong>{{ $leg->destination_name }}</strong>
                                    <div class="journey-muted">
                                        {{ $leg->destination_city ? $leg->destination_city . ', ' : '' }}{{ $leg->destination_country }}
                                    </div>
                                </td>
                                <td>{{ $leg->carrier_name ?? 'Belum ditentukan' }}</td>
                                <td>
                                    <span class="journey-status status-{{ $leg->status }}">
                                        {{ ucwords(str_replace('_', ' ', $leg->status)) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $leg->scheduled_departure_at
                                        ? \Illuminate\Support\Carbon::parse($leg->scheduled_departure_at)->format('d M Y, H:i')
                                        : '-' }}
                                </td>
                                <td>
                                    {{ $leg->scheduled_arrival_at
                                        ? \Illuminate\Support\Carbon::parse($leg->scheduled_arrival_at)->format('d M Y, H:i')
                                        : '-' }}
                                </td>
                                <td>
                                    <div class="journey-actions">
                                        <a class="journey-edit-link"
                                           href="{{ route('shipments.journey.edit', [$shipment, $leg->id]) }}">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('shipments.journey.destroy', [$shipment, $leg->id]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus tahapan perjalanan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="journey-delete-button">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', async function () {
    const mapElement = document.getElementById('journeyMap');
    const statusElement = document.getElementById('routeStatus');
    const modeElement = document.getElementById('transportModeLabel');

    if (!mapElement || typeof L === 'undefined') {
        if (mapElement) {
            mapElement.textContent = 'Peta gagal dimuat. Periksa koneksi internet.';
        }
        return;
    }

    const legs = @json($legs);

    const mainOrigin = @json($routeOrigin);
    const mainDestination = @json($routeDestination);
    const shipmentMode = normalizeMode(@json($shipment->transport_mode));

    const map = L.map('journeyMap').setView([0, 110], 4);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const modeNames = {
        land: 'Darat',
        sea: 'Laut',
        air: 'Udara'
    };

    const modeColors = {
        land: '#399bd0',
        sea: '#20a6a0',
        air: '#9574ce'
    };

    function normalizeMode(value) {
        const mode = String(value ?? '').trim().toLowerCase();

        if (['land', 'road', 'darat'].includes(mode)) return 'land';
        if (['sea', 'ship', 'water', 'laut'].includes(mode)) return 'sea';
        if (['air', 'flight', 'udara'].includes(mode)) return 'air';

        return 'land';
    }

    function validCoordinate(value) {
        return value !== null &&
            value !== undefined &&
            value !== '' &&
            Number.isFinite(Number(value));
    }

    function hasCoordinates(point) {
        return point &&
            validCoordinate(point.latitude) &&
            validCoordinate(point.longitude);
    }

    function pointFromLocation(location) {
        if (!location) return null;

        return {
            id: location.id,
            name: location.name,
            city: location.city,
            country: location.country,
            latitude: location.latitude,
            longitude: location.longitude
        };
    }

    function samePoint(a, b) {
        return a && b && String(a.id) === String(b.id);
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    const originPoint = pointFromLocation(mainOrigin);
    const destinationPoint = pointFromLocation(mainDestination);

    const validLegs = legs.map(leg => ({
        ...leg,
        normalizedMode: normalizeMode(leg.transport_mode),
        originPoint: {
            id: leg.origin_location_id,
            name: leg.origin_name,
            city: leg.origin_city,
            country: leg.origin_country,
            latitude: leg.origin_latitude,
            longitude: leg.origin_longitude
        },
        destinationPoint: {
            id: leg.destination_location_id,
            name: leg.destination_name,
            city: leg.destination_city,
            country: leg.destination_country,
            latitude: leg.destination_latitude,
            longitude: leg.destination_longitude
        }
    }));

    const usedModes = [...new Set([
        shipmentMode,
        ...validLegs.map(leg => leg.normalizedMode)
    ])];

    modeElement.textContent = usedModes
        .map(mode => modeNames[mode])
        .filter(Boolean)
        .join(' + ');

    if (!originPoint || !destinationPoint) {
        statusElement.textContent =
            'Lokasi Origin atau Destination Shipment belum tersedia.';
        return;
    }

    const boundsPoints = [];
    const markerKeys = new Set();
    let drawnSegments = 0;
    let roadFailures = 0;
    let missingCoordinates = 0;

    function addMarker(point, type, label) {
        if (!hasCoordinates(point)) {
            missingCoordinates++;
            return;
        }

        const key = String(point.id) + '-' + type;

        if (markerKeys.has(key)) return;
        markerKeys.add(key);

        const position = [
            Number(point.latitude),
            Number(point.longitude)
        ];

        boundsPoints.push(position);

        const colors = {
            origin: '#35a879',
            destination: '#e17b70',
            transit: '#64afe0'
        };

        const marker = L.circleMarker(position, {
            radius: type === 'transit' ? 7 : 9,
            color: '#ffffff',
            weight: 2,
            fillColor: colors[type],
            fillOpacity: 1
        }).addTo(map);

        marker.bindPopup(
            `<strong>${escapeHtml(point.name || 'Lokasi')}</strong><br>` +
            `${escapeHtml(point.city || '')} ${escapeHtml(point.country || '')}<br>` +
            `${escapeHtml(label)}`
        );
    }

    // Marker Origin dan Destination selalu ditampilkan.
    addMarker(originPoint, 'origin', 'Origin Shipment');
    addMarker(destinationPoint, 'destination', 'Destination Shipment');

    // RUTE UTAMA SHIPMENT DAN SETIAP TAHAPAN JOURNEY
    // Digambar secara terpisah agar moda transportasi tidak bercampur.

    const segments = [];

    // 1. Rute utama selalu Origin Shipment -> Destination Shipment.
    segments.push({
        start: originPoint,
        end: destinationPoint,
        mode: shipmentMode,
        label: 'Rute utama Shipment'
    });

    // 2. Setiap tahapan Journey memiliki rute dan moda sendiri.
    for (const leg of validLegs) {
        const legOrigin = leg.originPoint;
        const legDestination = leg.destinationPoint;

        if (!hasCoordinates(legOrigin) ||
            !hasCoordinates(legDestination)) {
            missingCoordinates++;
            continue;
        }

        // Tambahkan lokasi asal transit pada peta.
        if (!samePoint(legOrigin, originPoint) &&
            !samePoint(legOrigin, destinationPoint)) {
            addMarker(legOrigin, 'transit', 'Lokasi Transit');
        }

        // Tambahkan lokasi tujuan transit pada peta.
        if (!samePoint(legDestination, originPoint) &&
            !samePoint(legDestination, destinationPoint)) {
            addMarker(legDestination, 'transit', 'Lokasi Transit');
        }

        // Gunakan moda transportasi milik tahapan tersebut.
        segments.push({
            start: legOrigin,
            end: legDestination,
            mode: leg.normalizedMode,
            label: `Tahapan Journey ${leg.sequence}`
        });
    }

    function greatCircle(start, end, steps = 80) {
        const rad = value => value * Math.PI / 180;
        const deg = value => value * 180 / Math.PI;

        const lat1 = rad(start[0]);
        const lon1 = rad(start[1]);
        const lat2 = rad(end[0]);
        const lon2 = rad(end[1]);

        const d = 2 * Math.asin(Math.sqrt(
            Math.sin((lat2 - lat1) / 2) ** 2 +
            Math.cos(lat1) * Math.cos(lat2) *
            Math.sin((lon2 - lon1) / 2) ** 2
        ));

        if (d < 0.000001) return [start, end];

        const points = [];

        for (let i = 0; i <= steps; i++) {
            const f = i / steps;
            const A = Math.sin((1 - f) * d) / Math.sin(d);
            const B = Math.sin(f * d) / Math.sin(d);

            const x = A * Math.cos(lat1) * Math.cos(lon1) +
                B * Math.cos(lat2) * Math.cos(lon2);
            const y = A * Math.cos(lat1) * Math.sin(lon1) +
                B * Math.cos(lat2) * Math.sin(lon2);
            const z = A * Math.sin(lat1) + B * Math.sin(lat2);

            points.push([
                deg(Math.atan2(z, Math.sqrt(x * x + y * y))),
                deg(Math.atan2(y, x))
            ]);
        }

        return points;
    }

    function seaCorridor(start, end, steps = 60) {
        const points = [];
        const latDiff = end[0] - start[0];
        const lngDiff = end[1] - start[1];

        const offset = Math.min(
            4,
            Math.max(0.5, Math.sqrt(latDiff * latDiff + lngDiff * lngDiff) * 0.12)
        );

        const midLat = (start[0] + end[0]) / 2 + offset;
        const midLng = (start[1] + end[1]) / 2;

        for (let i = 0; i <= steps; i++) {
            const t = i / steps;
            const oneMinus = 1 - t;

            const lat = oneMinus * oneMinus * start[0] +
                2 * oneMinus * t * midLat +
                t * t * end[0];

            const lng = oneMinus * oneMinus * start[1] +
                2 * oneMinus * t * midLng +
                t * t * end[1];

            points.push([lat, lng]);
        }

        return points;
    }

    async function getRoadCoordinates(start, end) {
        const url =
            'https://router.project-osrm.org/route/v1/driving/' +
            Number(start.longitude) + ',' + Number(start.latitude) + ';' +
            Number(end.longitude) + ',' + Number(end.latitude);

        const response = await fetch(url + '?overview=full&geometries=geojson');

        if (!response.ok) {
            throw new Error('OSRM request failed.');
        }

        const data = await response.json();
        const coordinates = data?.routes?.[0]?.geometry?.coordinates;

        if (!coordinates || !coordinates.length) {
            throw new Error('Road route not found.');
        }

        return coordinates.map(point => [point[1], point[0]]);
    }

    for (const segment of segments) {
        if (!hasCoordinates(segment.start) || !hasCoordinates(segment.end)) {
            missingCoordinates++;
            continue;
        }

        const start = [
            Number(segment.start.latitude),
            Number(segment.start.longitude)
        ];

        const end = [
            Number(segment.end.latitude),
            Number(segment.end.longitude)
        ];

        let coordinates = [start, end];
        const mode = normalizeMode(segment.mode);

        if (mode === 'land') {
            try {
                coordinates = await getRoadCoordinates(
                    segment.start,
                    segment.end
                );
            } catch (error) {
                roadFailures++;

                L.polyline([start, end], {
                    color: modeColors.land,
                    weight: 3,
                    opacity: 0.8,
                    dashArray: '5, 8'
                }).addTo(map).bindPopup(
                    'Rute jalan belum tersedia. Garis putus-putus hanya penghubung lokasi.'
                );

                drawnSegments++;
                continue;
            }
        } else if (mode === 'sea') {
            coordinates = seaCorridor(start, end);
        } else if (mode === 'air') {
            coordinates = greatCircle(start, end);
        }

        const line = L.polyline(coordinates, {
            color: modeColors[mode] || '#7b91a5',
            weight: mode === 'sea' ? 5 : 4,
            opacity: 0.9,
            dashArray: mode === 'sea' ? '10, 7' : null,
            lineCap: 'round',
            lineJoin: 'round'
        }).addTo(map);

        line.bindPopup(
            `${escapeHtml(segment.label)} | ${modeNames[mode]}<br>` +
            `${escapeHtml(segment.start.name)} → ${escapeHtml(segment.end.name)}`
        );

        drawnSegments++;
    }

    if (boundsPoints.length) {
        map.fitBounds(boundsPoints, {
            padding: [40, 40],
            maxZoom: 8
        });
    }

    setTimeout(() => map.invalidateSize(), 300);

    const messages = [
        `${drawnSegments} segmen rute ditampilkan.`,
        validLegs.length
            ? `${validLegs.length} tahapan tambahan ditemukan.`
            : 'Rute utama ditampilkan tanpa tahapan transit tambahan.'
    ];

    if (roadFailures) {
        messages.push(`${roadFailures} rute darat tidak berhasil dimuat dari OSRM.`);
    }

    if (missingCoordinates) {
        messages.push(`${missingCoordinates} titik tidak memiliki koordinat lengkap.`);
    }

    if (usedModes.includes('sea')) {
        messages.push('Garis laut merupakan koridor perkiraan.');
    }

    if (usedModes.includes('air')) {
        messages.push('Garis udara merupakan perkiraan lintasan great-circle.');
    }

    statusElement.textContent = messages.join(' ');
});
</script>

@endsection
