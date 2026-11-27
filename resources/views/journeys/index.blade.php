
@extends('layouts.app')

@section('title', 'Shipment Journey')
@section('page-heading', 'Shipment Journey')

@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    .journey-page {
        color: #263b50;
    }

    .journey-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .journey-header h2 {
        margin: 0 0 6px;
        color: #244b70;
    }

    .journey-muted {
        color: #71869a;
        font-size: 13px;
    }

    .journey-card {
        background: #fff;
        border: 1px solid #dceaf5;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(60, 120, 160, .05);
    }

    .journey-card h3 {
        margin: 0 0 18px;
        color: #315c7e;
    }

    .journey-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #48657d;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #d4e3ef;
        border-radius: 8px;
        background: #fbfdff;
        color: #304b62;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #76b8e8;
        box-shadow: 0 0 0 3px rgba(118, 184, 232, .15);
    }

    .journey-subtitle {
        margin: 22px 0 14px;
        color: #456984;
    }

    .journey-form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 20px;
    }

    .journey-button {
        border: 0;
        border-radius: 8px;
        padding: 11px 17px;
        background: #64afe0;
        color: white;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .journey-button:hover {
        background: #428fc4;
    }

    .journey-cancel {
        color: #61798d;
        text-decoration: none;
        font-size: 14px;
    }

    .journey-table-wrap {
        overflow-x: auto;
    }

    .journey-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .journey-table th,
    .journey-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e8f0f6;
        text-align: left;
        font-size: 13px;
    }

    .journey-table th {
        color: #63809a;
        background: #f3f9fd;
        font-weight: 700;
    }

    .journey-table td {
        color: #3e586e;
    }

    .journey-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #eaf3fb;
        color: #477da8;
    }

    .status-in_transit {
        background: #e1f3ff;
        color: #287eb6;
    }

    .status-completed {
        background: #e4f6ed;
        color: #27845a;
    }

    .status-delayed {
        background: #fff0e8;
        color: #c56a3b;
    }

    .journey-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .journey-edit-link {
        color: #368bc2;
        text-decoration: none;
        font-weight: 600;
    }

    .journey-delete-button {
        border: 0;
        background: none;
        color: #d16d6d;
        cursor: pointer;
        font-weight: 600;
        padding: 0;
    }

    .journey-alert {
        padding: 12px 15px;
        border-radius: 9px;
        margin-bottom: 18px;
        background: #e8f7ef;
        color: #28744e;
    }

    .journey-empty {
        text-align: center;
        color: #8296a8;
        padding: 28px 10px;
    }

    .journey-map {
        width: 100%;
        height: 390px;
        border-radius: 12px;
        border: 1px solid #dceaf5;
        z-index: 1;
    }

    .map-note {
        font-size: 12px;
        color: #71869a;
        margin-top: 12px;
        line-height: 1.7;
    }

    .map-info {
        background: #f0f8fe;
        border: 1px solid #dcecf8;
        border-radius: 9px;
        padding: 12px 15px;
        margin-top: 14px;
        color: #52748e;
        font-size: 12px;
        line-height: 1.7;
    }

    .map-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        margin-top: 14px;
        font-size: 12px;
        color: #58778f;
    }

    .map-legend span {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .map-dot {
        width: 10px;
        height: 10px;
        display: inline-block;
        border-radius: 50%;
    }

    .map-origin {
        background: #35a879;
    }

    .map-destination {
        background: #e17b70;
    }

    .map-route {
        width: 20px;
        height: 3px;
        display: inline-block;
        border-radius: 3px;
    }

    .route-land {
        background: #399bd0;
    }

    .route-sea {
        background: #20a6a0;
    }

    .route-air {
        background: #9574ce;
    }

    .mode-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .mode-land {
        background: #e5f3fc;
        color: #368bc2;
    }

    .mode-sea {
        background: #e1f6f3;
        color: #168e85;
    }

    .mode-air {
        background: #f0eafd;
        color: #8260ba;
    }

    @media (max-width: 700px) {
        .journey-form-grid {
            grid-template-columns: 1fr;
        }

        .journey-card {
            padding: 16px;
        }

        .journey-map {
            height: 300px;
        }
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
        <div class="journey-alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="journey-alert" style="background:#fff0ed;color:#b94e43;">
            Periksa kembali data yang dimasukkan. Ada bagian yang belum valid.
        </div>
    @endif

    {{-- PETA PERJALANAN --}}
    <div class="journey-card">
        <h3>Shipment Route Map</h3>

        <div id="journeyMap" class="journey-map"></div>

        <div class="map-legend">
            <span>
                <i class="map-dot map-origin"></i>
                Titik awal tahapan
            </span>

            <span>
                <i class="map-dot map-destination"></i>
                Titik tujuan tahapan
            </span>

            <span>
                <i class="map-route route-land"></i>
                Darat
            </span>

            <span>
                <i class="map-route route-sea"></i>
                Laut
            </span>

            <span>
                <i class="map-route route-air"></i>
                Udara
            </span>
        </div>

        <div class="map-info">
            <strong>Moda Transportasi:</strong>
            <span id="transportModeLabel">Memuat...</span>

            <br>

            <span id="routeStatus">
                Sedang menyiapkan tampilan rute...
            </span>
        </div>

        <p class="map-note">
            Rute darat menggunakan layanan perutean jalan OSRM.
            Rute udara menggunakan perkiraan lintasan lengkung antartitik.
            Rute laut menghubungkan lokasi pelabuhan atau transit yang tercatat
            dalam Journey, bukan jalur pelayaran aktual.
        </p>
    </div>

    {{-- FORM TAMBAH JOURNEY --}}
    <div class="journey-card">
        <h3>Tambah Tahapan Perjalanan</h3>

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

    {{-- DAFTAR JOURNEY --}}
    <div class="journey-card">
        <h3>Daftar Tahapan Perjalanan</h3>

        @if($legs->isEmpty())
            <div class="journey-empty">
                Belum ada tahapan perjalanan untuk shipment ini.
            </div>
        @else
            <div class="journey-table-wrap">
                <table class="journey-table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Moda</th>
                            <th>Rute</th>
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

                                <td>
                                    {{ $leg->carrier_name ?? 'Belum ditentukan' }}
                                </td>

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
                                        <a
                                            class="journey-edit-link"
                                            href="{{ route('shipments.journey.edit', [$shipment, $leg->id]) }}"
                                        >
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
            mapElement.innerHTML =
                '<p style="padding:20px;color:#b94e43;">Peta gagal dimuat. Periksa koneksi internet.</p>';
        }

        return;
    }

    const map = L.map('journeyMap');

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const legs = @json($legs);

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

    const modeDash = {
        land: null,
        sea: '10, 6',
        air: null
    };

    const usedModes = [
        ...new Set(
            legs
                .map(leg => leg.transport_mode)
                .filter(mode => modeNames[mode])
        )
    ];

    modeElement.textContent = usedModes.length
        ? usedModes.map(mode => modeNames[mode]).join(' + ')
        : 'Belum ditentukan';

    if (!legs.length) {
        map.setView([0, 0], 2);

        statusElement.textContent =
            'Belum ada tahapan perjalanan yang dapat ditampilkan.';

        return;
    }

    /*
     * Memastikan koordinat benar-benar tersedia.
     * Number(null) akan menghasilkan 0, sehingga nilai kosong
     * harus diperiksa terlebih dahulu.
     */
    function validCoordinate(value) {
        return value !== null &&
            value !== undefined &&
            value !== '' &&
            Number.isFinite(Number(value));
    }

    /*
     * Mengumpulkan titik koordinat dari seluruh tahapan.
     */
    const routePoints = [];

    legs.forEach(function (leg) {

        if (
            validCoordinate(leg.origin_latitude) &&
            validCoordinate(leg.origin_longitude)
        ) {
            routePoints.push({
                lat: Number(leg.origin_latitude),
                lng: Number(leg.origin_longitude),
                name: leg.origin_name,
                city: leg.origin_city,
                country: leg.origin_country,
                type: 'Asal',
                sequence: leg.sequence
            });
        }

        if (
            validCoordinate(leg.destination_latitude) &&
            validCoordinate(leg.destination_longitude)
        ) {
            routePoints.push({
                lat: Number(leg.destination_latitude),
                lng: Number(leg.destination_longitude),
                name: leg.destination_name,
                city: leg.destination_city,
                country: leg.destination_country,
                type: 'Tujuan',
                sequence: leg.sequence
            });
        }

    });

    if (routePoints.length === 0) {
        map.setView([0, 0], 2);

        statusElement.textContent =
            'Koordinat lokasi belum tersedia. Lengkapi latitude dan longitude pada data Locations.';

        return;
    }

    /*
     * Menampilkan marker untuk setiap lokasi.
     */
    const allCoordinates = [];

    routePoints.forEach(function (point) {

        const position = [point.lat, point.lng];

        allCoordinates.push(position);

        const markerColor = point.type === 'Asal'
            ? '#35a879'
            : '#e17b70';

        const marker = L.circleMarker(position, {
            radius: 8,
            color: '#ffffff',
            weight: 2,
            fillColor: markerColor,
            fillOpacity: 1
        }).addTo(map);

        const popupContent = document.createElement('div');

        const title = document.createElement('strong');
        title.textContent = point.name || 'Lokasi';

        popupContent.appendChild(title);

        const details = document.createElement('div');

        details.textContent =
            (point.city || '') +
            (point.country ? ', ' + point.country : '');

        popupContent.appendChild(details);

        const stage = document.createElement('div');

        stage.textContent =
            'Tahapan: ' + point.sequence + ' - ' + point.type;

        popupContent.appendChild(stage);

        marker.bindPopup(popupContent);
    });

    /*
     * Membuat lintasan lengkung great-circle untuk udara.
     */
    function createGreatCircle(start, end, steps = 80) {

        const toRadians = degree => degree * Math.PI / 180;
        const toDegrees = radians => radians * 180 / Math.PI;

        const lat1 = toRadians(start[0]);
        const lon1 = toRadians(start[1]);

        const lat2 = toRadians(end[0]);
        const lon2 = toRadians(end[1]);

        const sinLat = Math.sin((lat2 - lat1) / 2);
        const sinLon = Math.sin((lon2 - lon1) / 2);

        const a =
            sinLat * sinLat +
            Math.cos(lat1) * Math.cos(lat2) *
            sinLon * sinLon;

        const angularDistance = 2 * Math.atan2(
            Math.sqrt(a),
            Math.sqrt(1 - a)
        );

        if (angularDistance < 0.000001) {
            return [start, end];
        }

        const result = [];

        for (let i = 0; i <= steps; i++) {

            const fraction = i / steps;

            const A = Math.sin(
                (1 - fraction) * angularDistance
            ) / Math.sin(angularDistance);

            const B = Math.sin(
                fraction * angularDistance
            ) / Math.sin(angularDistance);

            const x =
                A * Math.cos(lat1) * Math.cos(lon1) +
                B * Math.cos(lat2) * Math.cos(lon2);

            const y =
                A * Math.cos(lat1) * Math.sin(lon1) +
                B * Math.cos(lat2) * Math.sin(lon2);

            const z =
                A * Math.sin(lat1) +
                B * Math.sin(lat2);

            const latitude = Math.atan2(
                z,
                Math.sqrt(x * x + y * y)
            );

            const longitude = Math.atan2(y, x);

            result.push([
                toDegrees(latitude),
                toDegrees(longitude)
            ]);
        }

        return result;
    }

    /*
     * Mengambil rute jalan menggunakan OSRM.
     */
    async function getRoadRoute(start, end) {

        const startText = start[1] + ',' + start[0];
        const endText = end[1] + ',' + end[0];

        const url =
            'https://router.project-osrm.org/route/v1/driving/' +
            startText + ';' + endText +
            '?overview=full&geometries=geojson';

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error('Layanan rute jalan tidak tersedia.');
        }

        const data = await response.json();

        if (!data.routes || !data.routes.length) {
            throw new Error('Rute jalan tidak ditemukan.');
        }

        return data.routes[0].geometry.coordinates.map(function (point) {
            return [point[1], point[0]];
        });
    }

    /*
     * Menggambar setiap tahapan menggunakan moda masing-masing.
     */

    let roadFallbackUsed = false;
    let missingCoordinateCount = 0;
    let drawnSegments = 0;

    for (const leg of legs) {

        if (
            !validCoordinate(leg.origin_latitude) ||
            !validCoordinate(leg.origin_longitude) ||
            !validCoordinate(leg.destination_latitude) ||
            !validCoordinate(leg.destination_longitude)
        ) {
            missingCoordinateCount++;
            continue;
        }

        const start = [
            Number(leg.origin_latitude),
            Number(leg.origin_longitude)
        ];

        const end = [
            Number(leg.destination_latitude),
            Number(leg.destination_longitude)
        ];

        const mode = leg.transport_mode;
        const lineColor = modeColors[mode] || '#7b91a5';

        let segmentCoordinates = [start, end];
        let routeLine;

        if (mode === 'land') {

            try {
                segmentCoordinates = await getRoadRoute(start, end);

                routeLine = L.polyline(segmentCoordinates, {
                    color: lineColor,
                    weight: 5,
                    opacity: 0.95
                }).addTo(map);

            } catch (error) {

                roadFallbackUsed = true;

                // Garis tetap solid jika layanan OSRM gagal.
                // Ini hanya garis penghubung, bukan rute jalan aktual.
                routeLine = L.polyline(segmentCoordinates, {
                    color: lineColor,
                    weight: 4,
                    opacity: 0.8
                }).addTo(map);
            }

        } else if (mode === 'sea') {

            routeLine = L.polyline(segmentCoordinates, {
                color: lineColor,
                weight: 4,
                opacity: 0.9,
                dashArray: '10, 6'
            }).addTo(map);

        } else if (mode === 'air') {

            segmentCoordinates = createGreatCircle(start, end);

            routeLine = L.polyline(segmentCoordinates, {
                color: lineColor,
                weight: 4,
                opacity: 0.9
            }).addTo(map);

        } else {

            routeLine = L.polyline(segmentCoordinates, {
                color: lineColor,
                weight: 4,
                opacity: 0.8
            }).addTo(map);
        }

        // Popup dipasang langsung pada garis yang terlihat.
        const modeLabel = modeNames[mode] || 'Tidak diketahui';

        const segmentInfo =
            'Tahapan ' + leg.sequence +
            ' | Moda: ' + modeLabel +
            ' | ' + (leg.origin_name || 'Asal') +
            ' → ' + (leg.destination_name || 'Tujuan');

        routeLine.bindPopup(segmentInfo);

        drawnSegments++;
    }

    /*
     * Menyesuaikan peta dengan seluruh lokasi.
     */
    const bounds = L.latLngBounds(allCoordinates);

    map.fitBounds(bounds, {
        padding: [35, 35],
        maxZoom: 8
    });

    setTimeout(function () {
        map.invalidateSize();
    }, 200);

    /*
     * Status informasi peta.
     */
    const messages = [];

    if (drawnSegments === 0) {

        messages.push(
            'Belum ada segmen rute dengan koordinat lengkap.'
        );

    } else {

        messages.push(
            drawnSegments + ' tahapan perjalanan berhasil ditampilkan.'
        );

    }

    if (roadFallbackUsed) {
        messages.push(
            'Sebagian rute darat menggunakan garis penghubung putus-putus karena layanan OSRM tidak tersedia.'
        );
    }

    if (missingCoordinateCount > 0) {
        messages.push(
            missingCoordinateCount +
            ' tahapan dilewati karena koordinat belum lengkap.'
        );
    }

    if (usedModes.includes('air')) {
        messages.push(
            'Rute udara merupakan perkiraan lintasan great-circle, bukan jalur penerbangan aktual.'
        );
    }

    if (usedModes.includes('sea')) {
        messages.push(
            'Rute laut merupakan penghubung lokasi, bukan jalur pelayaran aktual.'
        );
    }

    statusElement.textContent = messages.join(' ');
});
</script>

@endsection
