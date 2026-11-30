
@extends('layouts.app')

@section('title', 'Shipment Journey')
@section('page-heading', 'Shipment Journey')

@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    .customer-journey {
        color: #193d59;
    }

    .journey-header {
        background: linear-gradient(135deg, #e4f6ff, #f3f9ff);
        border: 1px solid #d5edfa;
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .journey-header h3 {
        font-weight: 800;
        margin: 0 0 8px;
    }

    .journey-header p {
        margin: 0;
        color: #648096;
    }

    .journey-card {
        background: #fff;
        border: 1px solid #e4edf4;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 18px rgba(35, 91, 125, .05);
    }

    .journey-card h5 {
        font-weight: 800;
        margin-bottom: 18px;
        color: #193d59;
    }

    .journey-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .journey-info-item {
        background: #f6faff;
        border-radius: 12px;
        padding: 14px;
    }

    .journey-info-item small {
        display: block;
        color: #7891a4;
        margin-bottom: 5px;
    }

    .journey-info-item strong {
        display: block;
        overflow-wrap: anywhere;
    }

    #customerJourneyMap {
        width: 100%;
        height: 360px;
        border-radius: 13px;
        z-index: 1;
    }

    .timeline {
        position: relative;
        padding-left: 28px;
    }

    .timeline::before {
        content: "";
        position: absolute;
        left: 8px;
        top: 8px;
        bottom: 10px;
        width: 2px;
        background: #cce9f8;
    }

    .timeline-item {
        position: relative;
        padding: 0 0 24px 12px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -26px;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #58bdeb;
        border: 3px solid #e5f6ff;
        box-shadow: 0 0 0 2px #58bdeb;
    }

    .timeline-content {
        background: #f7fbff;
        border: 1px solid #e7f1f8;
        border-radius: 12px;
        padding: 15px;
    }

    .timeline-content h6 {
        font-weight: 800;
        margin: 0 0 8px;
    }

    .timeline-content p {
        margin: 4px 0;
        color: #627d91;
        font-size: 13px;
    }

    .status-pill {
        display: inline-block;
        background: #e5f5ff;
        color: #187db1;
        border-radius: 20px;
        padding: 5px 11px;
        font-size: 12px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .journey-empty {
        text-align: center;
        padding: 35px 15px;
        color: #7891a4;
        background: #f7fbff;
        border-radius: 12px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        color: #258fc5;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .back-link:hover {
        color: #193d59;
    }

    @media (max-width: 600px) {
        .journey-info {
            grid-template-columns: 1fr;
        }

        #customerJourneyMap {
            height: 280px;
        }

        .journey-card {
            padding: 15px;
        }
    }
</style>

<div class="customer-journey">

    <a
        href="{{ route('shipments.show', $shipment) }}"
        class="back-link"
    >
        <i class="fas fa-arrow-left"></i>
        Kembali ke Detail Shipment
    </a>

    <div class="journey-header">
        <h3>Shipment Journey</h3>
        <p>
            Berikut adalah informasi perjalanan pengiriman Anda.
            Halaman ini hanya dapat digunakan untuk melihat perkembangan pengiriman.
        </p>
    </div>

    <div class="journey-card">
        <h5>Informasi Pengiriman</h5>

        <div class="journey-info">
            <div class="journey-info-item">
                <small>Nomor Resi</small>
                <strong>{{ $shipment->tracking_number }}</strong>
            </div>

            <div class="journey-info-item">
                <small>Status Pengiriman</small>
                <strong>{{ str_replace('_', ' ', $shipment->status ?? '-') }}</strong>
            </div>

            <div class="journey-info-item">
                <small>Lokasi Asal</small>
                <strong>
                    {{ $routeOrigin->name ?? '-' }}
                    @if(!empty($routeOrigin?->city))
                        , {{ $routeOrigin->city }}
                    @endif
                </strong>
            </div>

            <div class="journey-info-item">
                <small>Lokasi Tujuan</small>
                <strong>
                    {{ $routeDestination->name ?? '-' }}
                    @if(!empty($routeDestination?->city))
                        , {{ $routeDestination->city }}
                    @endif
                </strong>
            </div>
        </div>
    </div>

    <div class="journey-card">
        <h5><i class="fas fa-map-marked-alt"></i> Peta Perjalanan</h5>

        @if($legs->count() > 0)
            <div id="customerJourneyMap"></div>
        @else
            <div class="journey-empty">
                <i class="fas fa-map fa-2x mb-2"></i>
                <p class="mb-0">Peta perjalanan belum tersedia.</p>
            </div>
        @endif
    </div>

    <div class="journey-card">
        <h5><i class="fas fa-route"></i> Riwayat Tahapan Perjalanan</h5>

        @if($legs->count() > 0)
            <div class="timeline">

                @foreach($legs as $leg)
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <h6>
                                Tahapan {{ $leg->sequence }}:
                                {{ $leg->origin_name }}
                                →
                                {{ $leg->destination_name }}
                            </h6>

                            <span class="status-pill">
                                {{ str_replace('_', ' ', $leg->status ?? 'pending') }}
                            </span>

                            <p>
                                <strong>Transportasi:</strong>
                                {{ ucfirst($leg->transport_mode ?? '-') }}
                            </p>

                            <p>
                                <strong>Carrier:</strong>
                                {{ $leg->carrier_name ?? '-' }}
                            </p>

                            <p>
                                <strong>Lokasi asal:</strong>
                                {{ $leg->origin_name }},
                                {{ $leg->origin_city }},
                                {{ $leg->origin_country }}
                            </p>

                            <p>
                                <strong>Lokasi tujuan:</strong>
                                {{ $leg->destination_name }},
                                {{ $leg->destination_city }},
                                {{ $leg->destination_country }}
                            </p>

                            @if($leg->scheduled_departure_at)
                                <p>
                                    <strong>Jadwal keberangkatan:</strong>
                                    {{ \Carbon\Carbon::parse($leg->scheduled_departure_at)->format('d M Y H:i') }}
                                </p>
                            @endif

                            @if($leg->scheduled_arrival_at)
                                <p>
                                    <strong>Estimasi kedatangan:</strong>
                                    {{ \Carbon\Carbon::parse($leg->scheduled_arrival_at)->format('d M Y H:i') }}
                                </p>
                            @endif

                            @if($leg->actual_departure_at)
                                <p>
                                    <strong>Keberangkatan aktual:</strong>
                                    {{ \Carbon\Carbon::parse($leg->actual_departure_at)->format('d M Y H:i') }}
                                </p>
                            @endif

                            @if($leg->actual_arrival_at)
                                <p>
                                    <strong>Kedatangan aktual:</strong>
                                    {{ \Carbon\Carbon::parse($leg->actual_arrival_at)->format('d M Y H:i') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>
        @else
            <div class="journey-empty">
                <i class="fas fa-clock fa-2x mb-2"></i>
                <p class="mb-0">
                    Belum ada tahapan perjalanan untuk pengiriman ini.
                </p>
            </div>
        @endif
    </div>

    <div class="text-muted small text-center mb-3">
        Informasi perjalanan ini bersifat read-only untuk Customer.
    </div>

</div>

@if($legs->count() > 0)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapElement = document.getElementById('customerJourneyMap');

            if (!mapElement) {
                return;
            }

            const map = L.map('customerJourneyMap');

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const points = [];

            @foreach($legs as $leg)
                @if(
                    $leg->origin_latitude !== null &&
                    $leg->origin_longitude !== null
                )
                    points.push([
                        Number(@json($leg->origin_latitude)),
                        Number(@json($leg->origin_longitude))
                    ]);
                @endif

                @if(
                    $leg->destination_latitude !== null &&
                    $leg->destination_longitude !== null
                )
                    points.push([
                        Number(@json($leg->destination_latitude)),
                        Number(@json($leg->destination_longitude))
                    ]);
                @endif
            @endforeach

            if (points.length === 0) {
                map.setView([0, 0], 2);
                return;
            }

            const validPoints = points.filter(function (point) {
                return Number.isFinite(point[0]) &&
                    Number.isFinite(point[1]);
            });

            if (validPoints.length === 0) {
                map.setView([0, 0], 2);
                return;
            }

            validPoints.forEach(function (point, index) {
                L.marker(point)
                    .addTo(map)
                    .bindPopup(index === 0
                        ? 'Lokasi perjalanan'
                        : 'Titik perjalanan ' + (index + 1)
                    );
            });

            if (validPoints.length > 1) {
                L.polyline(validPoints, {
                    color: '#269ed9',
                    weight: 4,
                    opacity: 0.85,
                    dashArray: '8, 8'
                }).addTo(map);
            }

            map.fitBounds(validPoints, {
                padding: [35, 35],
                maxZoom: 12
            });
        });
    </script>
@endif

@endsection
