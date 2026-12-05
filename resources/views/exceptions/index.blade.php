
@extends('layouts.app')

@section('title', 'Kendala Pengiriman')
@section('page-heading', 'Kendala Pengiriman')

@push('styles')
<style>
    .exception-page {
        max-width: 1150px;
        margin: auto;
        color: #3c5c72;
        font-family: 'Nunito', sans-serif;
    }

    .exception-page .intro {
        color: #829db1;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .exception-page .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .exception-page .stat-card {
        background: white;
        border: 1px solid #e5eff7;
        border-radius: 15px;
        padding: 19px;
        box-shadow: 0 8px 25px rgba(57,108,145,.045);
    }

    .exception-page .stat-label {
        color: #829db1;
        font-size: 11px;
        font-weight: 800;
    }

    .exception-page .stat-number {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
        margin-top: 8px;
    }

    .exception-page .panel {
        background: white;
        border: 1px solid #e5eff7;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 8px 25px rgba(57,108,145,.045);
    }

    .exception-page .panel h2 {
        color: #193d59;
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 17px;
    }

    .exception-page table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .exception-page th {
        background: #f2f9ff;
        color: #58778f;
        font-size: 10px;
        text-align: left;
        padding: 13px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .exception-page td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf3f8;
        color: #58778f;
        font-size: 11px;
        vertical-align: middle;
    }

    .exception-page .tracking {
        color: #218fc5;
        font-weight: 900;
        text-decoration: none;
    }

    .exception-page .tracking:hover {
        text-decoration: underline;
    }

    .exception-page .pill {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 900;
        white-space: nowrap;
    }

    .exception-page .open {
        background: #ffe8dc;
        color: #c76d4c;
    }

    .exception-page .investigating {
        background: #fff1c9;
        color: #a8791e;
    }

    .exception-page .resolved {
        background: #d9f6e9;
        color: #278a69;
    }

    .exception-page .severity-low {
        background: #e2f4ff;
        color: #218fc5;
    }

    .exception-page .severity-medium {
        background: #fff1c9;
        color: #a8791e;
    }

    .exception-page .severity-high,
    .exception-page .severity-critical {
        background: #ffe5e5;
        color: #bd5555;
    }

    .exception-page .description {
        max-width: 250px;
        overflow-wrap: anywhere;
    }

    .exception-page .view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #e2f4ff;
        color: #218fc5;
        font-size: 10px;
        font-weight: 900;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .exception-page .view-btn:hover {
        background: #269ed9;
        color: white;
        transform: translateY(-1px);
    }

    .exception-page .empty {
        color: #829db1;
        text-align: center;
        padding: 30px;
        font-size: 12px;
    }

    .exception-page .pagination {
        margin-top: 20px;
    }

    @media(max-width: 850px) {
        .exception-page .stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 500px) {
        .exception-page .stats {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .exception-page .stat-card {
            padding: 14px;
        }

        .exception-page .stat-number {
            font-size: 22px;
        }
    }
</style>
@endpush

@section('content')
@php
    $typeLabels = [
        'customs_hold' => 'Tertahan di Bea Cukai',
        'weather_delay' => 'Keterlambatan Akibat Cuaca',
        'port_congestion' => 'Kepadatan Pelabuhan',
        'damaged' => 'Barang Rusak',
        'misrouted' => 'Salah Rute Pengiriman',
        'documentation_issue' => 'Masalah Dokumen',
    ];

    $statusLabels = [
        'open' => 'Belum Ditangani',
        'investigating' => 'Sedang Ditangani',
        'resolved' => 'Selesai',
    ];

    $severityLabels = [
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
        'critical' => 'Kritis',
    ];
@endphp

<div class="exception-page">
    <p class="intro">
        Pantau dan kelola kendala yang terjadi selama proses pengiriman.
    </p>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Kendala</div>
            <div class="stat-number">{{ $totalExceptions }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Belum Ditangani</div>
            <div class="stat-number">{{ $openExceptions }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Sedang Ditangani</div>
            <div class="stat-number">{{ $investigatingExceptions }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-number">{{ $resolvedExceptions }}</div>
        </div>
    </div>

    <div class="panel">
        <h2>Daftar Kendala Pengiriman</h2>

        @if($exceptions->isEmpty())
            <div class="empty">
                Belum ada kendala pengiriman yang tercatat.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tracking Number</th>
                            <th>Jenis Kendala</th>
                            <th>Deskripsi</th>
                            <th>Severity</th>
                            <th>Status</th>
                            <th>Waktu Deteksi</th>
                            <th>Waktu Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($exceptions as $exception)
                            @php
                                $status = strtolower($exception->status);
                                $severity = strtolower($exception->severity);
                                $type = strtolower($exception->type);
                            @endphp

                            <tr>
                                <td>
                                    <a class="tracking"
                                       href="{{ route('shipments.show', $exception->shipment_id) }}">
                                        {{ $exception->tracking_number }}
                                    </a>
                                </td>

                                <td>
                                    {{ $typeLabels[$type] ?? ucwords(str_replace('_', ' ', $type)) }}
                                </td>

                                <td class="description">
                                    {{ $exception->description }}
                                </td>

                                <td>
                                    <span class="pill severity-{{ $severity }}">
                                        {{ $severityLabels[$severity] ?? strtoupper($severity) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pill {{ $status }}">
                                        {{ $statusLabels[$status] ?? strtoupper($status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $exception->created_at
                                        ? \Carbon\Carbon::parse($exception->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $exception->resolved_at
                                        ? \Carbon\Carbon::parse($exception->resolved_at)->locale('id')->translatedFormat('d M Y, H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <a class="view-btn"
                                       href="{{ route('shipments.show', $exception->shipment_id) }}">
                                        <span>◉</span> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $exceptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
