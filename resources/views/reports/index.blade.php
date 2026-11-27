
@extends('layouts.app')

@section('title', 'Laporan')
@section('page-heading', 'Laporan')

@section('content')

<style>
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .report-header h1 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .report-header p {
        color: #829db1;
        font-size: 13px;
        margin-top: 4px;
    }

    .print-btn {
        border: none;
        background: #269ed9;
        color: white;
        padding: 11px 19px;
        border-radius: 11px;
        font-family: inherit;
        font-weight: 900;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    .print-btn:hover {
        background: #1688c2;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 20px;
        border-radius: 17px;
        border: 1px solid #e4eff7;
        box-shadow: 0 5px 18px rgba(52, 116, 153, .05);
    }

    .summary-card span {
        display: block;
        color: #829db1;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .summary-card h2 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .summary-card small {
        color: #91a9ba;
        font-size: 11px;
    }

    .filter-card,
    .table-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 17px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(52, 116, 153, .04);
    }

    .section-title {
        color: #193d59;
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 17px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
        gap: 13px;
        align-items: end;
    }

    .form-group label {
        display: block;
        color: #52758f;
        font-size: 12px;
        font-weight: 900;
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #dceaf3;
        border-radius: 10px;
        outline: none;
        font-family: inherit;
        color: #3c5c72;
        background: #fbfdff;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #58bdeb;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .filter-btn,
    .reset-btn {
        border: none;
        border-radius: 10px;
        padding: 11px 16px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 900;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .filter-btn {
        background: #269ed9;
        color: white;
    }

    .reset-btn {
        background: #edf5fa;
        color: #52758f;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .report-table th {
        background: #f1f8fd;
        color: #64849c;
        text-align: left;
        padding: 13px 12px;
        font-size: 11px;
        font-weight: 900;
        white-space: nowrap;
    }

    .report-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf3f7;
        color: #52758f;
        font-size: 12px;
        font-weight: 700;
    }

    .tracking-number {
        color: #168dc9;
        font-weight: 900;
    }

    .view-btn {
        display: inline-block;
        padding: 7px 14px;
        background: #dceeff;
        color: #2875ad;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 900;
        transition: .2s;
        white-space: nowrap;
    }

    .view-btn:hover {
        background: #c5e3ff;
        color: #185b91;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 900;
        white-space: nowrap;
        background: #edf3f8;
        color: #52758f;
    }

    .status-delivered,
    .status-picked-up {
        background: #ddf7eb;
        color: #278a69;
    }

    .status-in-transit,
    .status-booked {
        background: #e1f3ff;
        color: #218ec6;
    }

    .status-delayed {
        background: #fff0d9;
        color: #c18428;
    }

    .status-cancelled {
        background: #ffe5e5;
        color: #bd5555;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: #829db1;
    }

    .empty-state strong {
        display: block;
        color: #52758f;
        margin-bottom: 5px;
    }

    .report-footer {
        color: #91a9ba;
        font-size: 11px;
        text-align: right;
        margin-top: 15px;
    }

    .print-only {
        display: none;
    }

    @media(max-width: 1000px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-form {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .summary-grid,
        .filter-form {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            width: 100%;
        }

        .filter-actions button,
        .filter-actions a {
            flex: 1;
            text-align: center;
        }
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body {
            background: white !important;
        }

        .sidebar,
        .topbar,
        .filter-card,
        .print-btn,
        .report-header p,
        .screen-only {
            display: none !important;
        }

        .main {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .report-header {
            margin-bottom: 15px;
        }

        .report-header h1 {
            font-size: 20px;
            color: #193d59 !important;
        }

        .summary-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 18px;
        }

        .summary-card {
            padding: 10px;
            box-shadow: none;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        .summary-card span {
            font-size: 9px;
        }

        .summary-card h2 {
            font-size: 19px;
        }

        .summary-card small {
            font-size: 8px;
        }

        .print-only {
            display: block !important;
        }

        .print-title {
            text-align: center;
            margin: 18px 0;
        }

        .print-title h2 {
            color: #193d59;
            font-size: 17px;
            margin-bottom: 5px;
        }

        .print-title p {
            font-size: 10px;
            color: #555;
        }

        .print-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .print-shipment {
            border: 1px solid #cbd8e0;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 12px;
            break-inside: avoid;
        }

        .print-shipment h3 {
            font-size: 12px;
            color: #168dc9;
            margin-bottom: 9px;
        }

        .print-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px 15px;
        }

        .print-detail {
            font-size: 9px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .print-detail strong {
            display: block;
            color: #193d59;
        }

        .print-detail span {
            color: #444;
        }

        .print-exceptions {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            font-size: 9px;
        }

        .print-exceptions strong {
            color: #193d59;
        }

        .print-note {
            font-size: 9px;
            color: #555;
            margin-top: 20px;
        }

        .report-footer {
            font-size: 9px;
            color: #555;
        }
    }
</style>

@php
    $dateFrom = request('date_from');
    $dateTo = request('date_to');
    $selectedStatus = request('status');
@endphp

<div class="report-header">
    <div>
        <h1>Laporan Pengiriman 📊</h1>
        <p>Ringkasan dan informasi aktivitas pengiriman.</p>
    </div>

    <button type="button" class="print-btn" onclick="window.print()">
        🖨 Cetak Laporan
    </button>
</div>

<div class="summary-grid">
    <div class="summary-card">
        <span>Total Pengiriman</span>
        <h2>{{ $totalShipments }}</h2>
        <small>Berdasarkan filter yang dipilih</small>
    </div>

    <div class="summary-card">
        <span>Dalam Perjalanan</span>
        <h2>{{ $statusCounts->get('IN_TRANSIT', 0) }}</h2>
        <small>Pengiriman yang sedang berlangsung</small>
    </div>

    <div class="summary-card">
        <span>Terkirim</span>
        <h2>{{ $statusCounts->get('DELIVERED', 0) }}</h2>
        <small>Pengiriman berhasil diterima</small>
    </div>

    <div class="summary-card">
        <span>Terlambat</span>
        <h2>{{ $statusCounts->get('DELAYED', 0) }}</h2>
        <small>Pengiriman yang mengalami keterlambatan</small>
    </div>
</div>

<div class="filter-card">
    <div class="section-title">Filter Laporan</div>

    <form action="{{ route('reports.index') }}" method="GET" class="filter-form">
        <div class="form-group">
            <label for="date_from">Tanggal Mulai</label>
            <input
                type="date"
                id="date_from"
                name="date_from"
                value="{{ request('date_from') }}"
            >
        </div>

        <div class="form-group">
            <label for="date_to">Tanggal Akhir</label>
            <input
                type="date"
                id="date_to"
                name="date_to"
                value="{{ request('date_to') }}"
            >
        </div>

        <div class="form-group">
            <label for="status">Status Pengiriman</label>
            <select name="status" id="status">
                <option value="">Semua Status</option>
                @foreach($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="filter-btn">Terapkan</button>
            <a href="{{ route('reports.index') }}" class="reset-btn">Atur Ulang</a>
        </div>
    </form>
</div>

{{-- Tabel untuk tampilan halaman --}}
<div class="table-card screen-only">
    <div class="section-title">Data Pengiriman</div>

    <div class="table-wrap">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Resi</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Lokasi Asal</th>
                    <th>Lokasi Tujuan</th>
                    <th>Transportasi</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($shipments as $index => $shipment)
                    @php
                        $statusClass = strtolower(str_replace('_', '-', $shipment->status));
                    @endphp

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <a
                                href="{{ route('shipments.show', $shipment) }}"
                                class="tracking-number"
                                style="text-decoration:none;"
                            >
                                {{ $shipment->tracking_number }}
                            </a>
                        </td>

                        <td>{{ $shipment->sender->name ?? '-' }}</td>
                        <td>{{ $shipment->recipient->name ?? '-' }}</td>
                        <td>{{ $shipment->origin->name ?? '-' }}</td>
                        <td>{{ $shipment->destination->name ?? '-' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $shipment->transport_mode ?? '-')) }}</td>

                        <td>
                            <span class="status status-{{ $statusClass }}">
                                {{ $statusOptions[strtoupper($shipment->status)] ?? $shipment->status }}
                            </span>
                        </td>

                        <td>{{ $shipment->created_at?->format('d M Y') ?? '-' }}</td>

                        <td>
                            <a
                                href="{{ route('shipments.show', $shipment) }}"
                                class="view-btn"
                            >
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <strong>Data Pengiriman Tidak Ditemukan</strong>
                                Coba ubah filter tanggal atau status pengiriman.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="report-footer">
        Total data: {{ $totalShipments }} pengiriman
    </div>
</div>

{{-- Rincian khusus dokumen cetak --}}
<div class="print-only">

    <div class="print-title">
        <h2>LAPORAN OPERASIONAL PENGIRIMAN</h2>
        <p>CargoTrace - Sistem Informasi Pemantauan Pengiriman</p>
    </div>

    <div class="print-meta">
        <div>
            <strong>Periode:</strong>
            @if($dateFrom || $dateTo)
                {{ $dateFrom ? \Carbon\Carbon::parse($dateFrom)->format('d M Y') : 'Awal' }}
                -
                {{ $dateTo ? \Carbon\Carbon::parse($dateTo)->format('d M Y') : 'Sekarang' }}
            @else
                Seluruh Periode
            @endif
        </div>

        <div>
            <strong>Tanggal Cetak:</strong>
            {{ now()->format('d M Y H:i') }}
        </div>

        <div>
            <strong>Filter Status:</strong>
            {{ $selectedStatus ? ($statusOptions[$selectedStatus] ?? $selectedStatus) : 'Semua Status' }}
        </div>

        <div>
            <strong>Total Data:</strong>
            {{ $totalShipments }} Pengiriman
        </div>
    </div>

    @forelse($shipments as $index => $shipment)

        <div class="print-shipment">

            <h3>
                {{ $index + 1 }}. {{ $shipment->tracking_number }}
            </h3>

            <div class="print-detail-grid">

                <div class="print-detail">
                    <strong>Nama Pengirim</strong>
                    <span>{{ $shipment->sender->name ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Nama Penerima</strong>
                    <span>{{ $shipment->recipient->name ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Perusahaan Kurir</strong>
                    <span>{{ $shipment->carrier->name ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Jenis Transportasi</strong>
                    <span>{{ ucfirst(str_replace('_', ' ', $shipment->transport_mode ?? '-')) }}</span>
                </div>

                <div class="print-detail">
                    <strong>Lokasi Asal</strong>
                    <span>{{ $shipment->origin->name ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Lokasi Tujuan</strong>
                    <span>{{ $shipment->destination->name ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Deskripsi Barang</strong>
                    <span>{{ $shipment->package_description ?: '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Berat Barang</strong>
                    <span>{{ $shipment->weight !== null ? number_format((float) $shipment->weight, 2, ',', '.') . ' kg' : '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Nilai Deklarasi</strong>
                    <span>
                        {{ $shipment->declared_value !== null
                            ? ($shipment->currency ?? '') . ' ' . number_format((float) $shipment->declared_value, 2, ',', '.')
                            : '-' }}
                    </span>
                </div>

                <div class="print-detail">
                    <strong>Status Pengiriman</strong>
                    <span>{{ $statusOptions[strtoupper($shipment->status)] ?? $shipment->status }}</span>
                </div>

                <div class="print-detail">
                    <strong>Tanggal Dibuat</strong>
                    <span>{{ $shipment->created_at?->format('d M Y H:i') ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Tanggal Pengiriman</strong>
                    <span>{{ $shipment->shipped_at?->format('d M Y H:i') ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Estimasi Tiba</strong>
                    <span>{{ $shipment->estimated_delivery_at?->format('d M Y H:i') ?? '-' }}</span>
                </div>

                <div class="print-detail">
                    <strong>Tanggal Diterima</strong>
                    <span>{{ $shipment->delivered_at?->format('d M Y H:i') ?? '-' }}</span>
                </div>

            </div>

            <div class="print-exceptions">
                <strong>Kendala Pengiriman:</strong>

                @if($shipment->exceptions->count() > 0)
                    <ul>
                        @foreach($shipment->exceptions as $exception)
                            <li>
                                {{ ucfirst(str_replace('_', ' ', $exception->type)) }}
                                -
                                {{ ucfirst($exception->severity) }}
                                -
                                {{ ucfirst($exception->status) }}
                                @if($exception->description)
                                    : {{ $exception->description }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    Tidak ada kendala yang tercatat.
                @endif
            </div>

        </div>

    @empty
        <p>Tidak ada data pengiriman untuk ditampilkan.</p>
    @endforelse

    <div class="print-note">
        Dokumen ini dibuat secara otomatis melalui sistem CargoTrace.
    </div>

</div>

@endsection
