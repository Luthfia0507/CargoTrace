
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<style>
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

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .section-heading h3,
    .panel-title h3 {
        color: #193d59;
        font-size: 17px;
        font-weight: 900;
    }

    .section-heading p {
        color: #829db1;
        font-size: 11px;
        margin-top: 3px;
    }

    .metrics {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 17px;
        margin-bottom: 30px;
    }

    .metric {
        padding: 21px;
        border-radius: 19px;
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
        color: #193d59;
        font-size: 31px;
        font-weight: 900;
    }

    .metric small {
        color: #7893a6;
        font-size: 11px;
        font-weight: 700;
    }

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
        color: #829db1;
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
    .status.pending, .status.created { background: #edf1f5; color: #73899b; }

    .empty-state {
        text-align: center;
        padding: 30px 10px;
        color: #829db1;
        font-size: 12px;
    }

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
        color: #193d59;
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

    @media(max-width: 1100px) {
        .metrics {
            grid-template-columns: repeat(2, 1fr);
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 700px) {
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
    }
</style>

{{-- SAMBUTAN --}}
<section class="welcome">
    <div class="welcome-decoration"></div>

    <div>
        <h1>Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
        <p>Pantau seluruh pengiriman dan pastikan setiap barang sampai ke tujuan.</p>
    </div>

    <div class="welcome-tag">
        🌤 Ringkasan CargoTrace
    </div>
</section>

{{-- RINGKASAN PENGIRIMAN --}}
<div class="section-heading">
    <div>
        <h3>Ringkasan Pengiriman</h3>
        <p>Informasi keseluruhan aktivitas pengiriman barang.</p>
    </div>
</div>

<section class="metrics">

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Total Pengiriman</span>
            <div class="metric-icon">📦</div>
        </div>
        <h2>{{ number_format($totalShipments ?? 0) }}</h2>
        <small>Seluruh pengiriman terdaftar</small>
    </div>

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Dalam Perjalanan</span>
            <div class="metric-icon">🚢</div>
        </div>
        <h2>{{ number_format($inTransitShipments ?? 0) }}</h2>
        <small>Pengiriman yang sedang berlangsung</small>
    </div>

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Telah Diterima</span>
            <div class="metric-icon">✅</div>
        </div>
        <h2>{{ number_format($deliveredShipments ?? 0) }}</h2>
        <small>Pengiriman berhasil sampai tujuan</small>
    </div>

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Terlambat / Bermasalah</span>
            <div class="metric-icon">⚠️</div>
        </div>
        <h2>{{ number_format($delayedShipments ?? 0) }}</h2>
        <small>{{ number_format($openExceptions ?? 0) }} kendala belum diselesaikan</small>
    </div>

</section>

{{-- PENGIRIMAN TERBARU DAN KENDALA --}}
<section class="content-grid">

    <div class="panel">
        <div class="panel-title">
            <h3>Pengiriman Terbaru</h3>
            <span>Aktivitas terkini</span>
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
                        <tr>
                            <td class="tracking">
                                {{ $shipment->tracking_number }}
                            </td>

                            <td>{{ $shipment->destination->name ?? '-' }}</td>

                            <td>{{ $shipment->carrier->name ?? '-' }}</td>

                            <td>
                                @php
                                    $rawStatus = strtolower(str_replace(' ', '_', $shipment->status ?? 'pending'));

                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'created' => 'created',
                                        'booked' => 'Booked',
                                        'picked_up' => 'Picked Up',
                                        'in_transit' => 'In Transit',
                                        'delivered' => 'Delivered',
                                        'delayed' => 'Delayed',
                                        'cancelled' => 'Cancleled',
                                        'exception' => 'Exception',
                                    ];

                                    $displayStatus = $statusLabels[$rawStatus] ?? ucwords(str_replace('_', ' ', $shipment->status ?? 'Pending'));
                                @endphp

                                <span class="status {{ $rawStatus }}">
                                    {{ $displayStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada data pengiriman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- KENDALA PENGIRIMAN --}}
    <div class="panel">
        <div class="panel-title">
            <h3>Perlu Perhatian</h3>
            <span>Kendala pengiriman</span>
        </div>

        @forelse($latestExceptions ?? [] as $exception)
            <div class="exception-item">

                <div class="exception-top">
                    <span class="exception-name">
                        {{ ucwords(str_replace('_', ' ', $exception->type)) }}
                    </span>

                    <span class="severity">
                        @php
                            $severityLabels = [
                                'low' => 'Low',
                                'medium' => 'Medium',
                                'high' => 'High',
                                'critical' => 'Critical',
                            ];
                        @endphp

                        {{ $severityLabels[strtolower($exception->severity ?? 'medium')] ?? ucfirst($exception->severity ?? 'medium') }}
                    </span>
                </div>

                <p>{{ $exception->description }}</p>

                <small>
                    Nomor Pelacakan:
                    {{ $exception->shipment->tracking_number ?? '-' }}
                </small>

            </div>
        @empty
            <div class="empty-state">
                <div style="font-size: 30px; margin-bottom: 8px;">🎉</div>
                Tidak ada kendala pengiriman saat ini.
            </div>
        @endforelse
    </div>

</section>

<div class="footer-note">
    CargoTrace — Sistem Informasi Pemantauan Pengiriman Internasional
</div>

@endsection
