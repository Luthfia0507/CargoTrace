@extends('layouts.app')

@section('title', 'Detail Pengiriman')
@section('page-heading', 'Detail Pengiriman')

@push('styles')
<style>
    .shipment-detail-page {
        max-width: 1100px;
        margin: 0 auto;
        color: #3c5c72;
        font-family: 'Nunito', sans-serif;
    }

    .shipment-detail-page .back {
        display: inline-block;
        margin-bottom: 20px;
        color: #269ed9;
        text-decoration: none;
        font-weight: 900;
        font-size: 13px;
    }

    .shipment-detail-page .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .shipment-detail-page h1 {
        color: #193d59;
        font-size: 26px;
        font-weight: 900;
    }

    .shipment-detail-page .sub {
        color: #829db1;
        font-size: 12px;
        margin-top: 5px;
    }

    .shipment-detail-page .tracking {
        color: #218fc5;
        font-size: 14px;
        font-weight: 900;
    }

    .shipment-detail-page .panel {
        background: white;
        border: 1px solid #e5eff7;
        border-radius: 18px;
        padding: 23px;
        margin-bottom: 20px;
        box-shadow: 0 8px 25px rgba(57,108,145,.045);
    }

    .shipment-detail-page .panel h2 {
        color: #193d59;
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 18px;
    }

    .shipment-detail-page .notice {
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 17px;
        background: #dff7ec;
        color: #278a69;
        font-size: 12px;
        font-weight: 800;
    }

    .shipment-detail-page .error-notice {
        background: #ffe5e5;
        color: #bd5555;
    }

    .shipment-detail-page .status {
        display: inline-block;
        border-radius: 20px;
        padding: 7px 12px;
        background: #d9f2ff;
        color: #188dc7;
        font-size: 10px;
        font-weight: 900;
    }

    .shipment-detail-page .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .shipment-detail-page .info-label {
        display: block;
        color: #829db1;
        font-size: 10px;
        font-weight: 900;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .shipment-detail-page .info-value {
        color: #3c5c72;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .shipment-detail-page .route-box {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 15px;
        background: #f2f9ff;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .shipment-detail-page .route-place:last-child {
        text-align: right;
    }

    .shipment-detail-page .route-place strong {
        color: #193d59;
        font-size: 15px;
    }

    .shipment-detail-page .route-place small {
        display: block;
        color: #829db1;
        font-size: 11px;
        margin-top: 4px;
    }

    .shipment-detail-page .route-arrow {
        color: #269ed9;
        font-size: 22px;
    }

    .shipment-detail-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .shipment-detail-page .field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .shipment-detail-page .field.full {
        grid-column: 1 / -1;
    }

    .shipment-detail-page label {
        font-size: 11px;
        font-weight: 900;
        color: #58778f;
    }

    .shipment-detail-page input,
    .shipment-detail-page select,
    .shipment-detail-page textarea {
        width: 100%;
        border: 1px solid #dceaf4;
        background: #fbfdff;
        border-radius: 10px;
        padding: 11px 13px;
        font-family: inherit;
        color: #3c5c72;
        font-size: 12px;
        outline: none;
    }

    .shipment-detail-page textarea {
        min-height: 75px;
        resize: vertical;
    }

    .shipment-detail-page input:focus,
    .shipment-detail-page select:focus,
    .shipment-detail-page textarea:focus {
        border-color: #58bdeb;
    }

    .shipment-detail-page .btn {
        display: inline-block;
        border: 0;
        background: #269ed9;
        color: white;
        border-radius: 10px;
        padding: 11px 17px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        text-decoration: none;
    }

    .shipment-detail-page .btn:hover {
        background: #168bc5;
    }

    .shipment-detail-page .btn-green {
        background: #43a98b;
    }

    .shipment-detail-page .btn-green:hover {
        background: #318c72;
    }

    .shipment-detail-page .btn-warning {
        background: #d99b35;
    }

    .shipment-detail-page .btn-warning:hover {
        background: #bd8122;
    }

    .shipment-detail-page .timeline {
        border-left: 2px solid #dceefa;
        margin-left: 9px;
        padding-left: 22px;
    }

    .shipment-detail-page .event {
        position: relative;
        padding-bottom: 22px;
    }

    .shipment-detail-page .event:last-child {
        padding-bottom: 0;
    }

    .shipment-detail-page .event::before {
        content: '';
        position: absolute;
        left: -29px;
        top: 4px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #58bdeb;
        border: 3px solid #e5f6ff;
    }

    .shipment-detail-page .event strong {
        display: block;
        color: #193d59;
        font-size: 12px;
        font-weight: 900;
    }

    .shipment-detail-page .event p {
        color: #64849c;
        font-size: 11px;
        margin-top: 4px;
    }

    .shipment-detail-page .event small {
        display: block;
        color: #9aafbe;
        font-size: 10px;
        margin-top: 5px;
    }

    .shipment-detail-page .exception {
        border: 1px solid #edf1f5;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
    }

    .shipment-detail-page .exception strong {
        color: #193d59;
        font-size: 12px;
    }

    .shipment-detail-page .exception p {
        color: #829db1;
        font-size: 11px;
        margin: 6px 0;
    }

    .shipment-detail-page .exception small {
        color: #829db1;
        font-size: 10px;
    }

    .shipment-detail-page .exception-status {
        display: inline-block;
        font-size: 9px;
        font-weight: 900;
        border-radius: 20px;
        padding: 5px 9px;
        background: #ffe5d8;
        color: #c76d4c;
        white-space: nowrap;
    }

    .shipment-detail-page .resolved {
        background: #d9f6e9;
        color: #278a69;
    }

    .shipment-detail-page .investigating {
        background: #fff1c9;
        color: #a8791e;
    }

    .shipment-detail-page .exception-head {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .shipment-detail-page .resolve-form {
        margin-top: 10px;
    }

    .shipment-detail-page .empty {
        color: #829db1;
        font-size: 12px;
        padding: 15px 0;
    }

    .shipment-detail-page .journey-btn {
        display: inline-block;
        background: #e2f4ff;
        color: #218fc5;
        border: 1px solid #c5e8fa;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 11px;
        font-weight: 900;
        text-decoration: none;
        transition: .2s;
    }

    .shipment-detail-page .journey-btn:hover {
        background: #269ed9;
        color: white;
    }

    /* TOMBOL EDIT SHIPMENT */
    .shipment-detail-page .edit-detail-btn {
        display: inline-block;
        background: #269ed9;
        color: white;
        border: 1px solid #269ed9;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 11px;
        font-weight: 900;
        text-decoration: none;
        transition: .2s;
    }

    .shipment-detail-page .edit-detail-btn:hover {
        background: #168bc5;
        border-color: #168bc5;
        color: white;
    }

    .shipment-detail-page .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media(max-width: 700px) {
        .shipment-detail-page .header {
            align-items: flex-start;
            flex-direction: column;
        }

        .shipment-detail-page .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .shipment-detail-page .route-box {
            grid-template-columns: 1fr;
        }

        .shipment-detail-page .route-place:last-child {
            text-align: left;
        }

        .shipment-detail-page .route-arrow {
            transform: rotate(90deg);
        }

        .shipment-detail-page .form-grid {
            grid-template-columns: 1fr;
        }

        .shipment-detail-page .field.full {
            grid-column: auto;
        }
    }
</style>
@endpush

@section('content')

@php
    $statusLabels = [
        'created' => 'Dibuat',
        'booked' => 'Dipesan',
        'picked_up' => 'Telah Dijemput',
        'in_transit' => 'Dalam Perjalanan',
        'delayed' => 'Tertunda',
        'delivered' => 'Telah Diterima',
        'cancelled' => 'Dibatalkan',
    ];

    $exceptionTypeLabels = [
        'customs_hold' => 'Tertahan di Bea Cukai',
        'weather_delay' => 'Keterlambatan Akibat Cuaca',
        'port_congestion' => 'Kepadatan Pelabuhan',
        'damaged' => 'Barang Rusak',
        'misrouted' => 'Salah Rute Pengiriman',
        'documentation_issue' => 'Masalah Dokumen',
    ];

    $exceptionStatusLabels = [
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

    $transportModeLabels = [
        'air' => 'Udara',
        'sea' => 'Laut',
        'land' => 'Darat',
        'road' => 'Darat',
        'rail' => 'Kereta',
    ];

    $isOperator = auth()->user()->role
        && in_array(auth()->user()->role->name, ['admin', 'operator']);
@endphp

<div class="shipment-detail-page">

    <a href="{{ route('shipments.index') }}" class="back">
        ← Kembali ke Daftar Pengiriman
    </a>

    <div class="header">
        <div>
            <h1>Detail Pengiriman 📦</h1>
            <p class="sub">Informasi lengkap pengiriman dan riwayat pelacakan</p>
        </div>

        <div class="header-actions">
            <div class="tracking">{{ $shipment->tracking_number }}</div>

            @if($isOperator)
                <a href="{{ route('shipments.edit', $shipment) }}"
                   class="edit-detail-btn">
                    ✏ Edit Shipment
                </a>
            @endif

            <a href="{{ route('shipments.journey.index', $shipment) }}"
               class="journey-btn">
                ✈ Shipment Journey
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="notice error-notice">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- RINGKASAN PENGIRIMAN --}}
    <div class="panel">
        <h2>Ringkasan Pengiriman</h2>

        <div class="route-box">
            <div class="route-place">
                <span class="info-label">Asal Pengiriman</span>
                <strong>{{ $shipment->origin->name ?? '-' }}</strong>
                <small>{{ $shipment->origin->country ?? '-' }}</small>
            </div>

            <div class="route-arrow">➜</div>

            <div class="route-place">
                <span class="info-label">Tujuan Pengiriman</span>
                <strong>{{ $shipment->destination->name ?? '-' }}</strong>
                <small>{{ $shipment->destination->country ?? '-' }}</small>
            </div>
        </div>

        <div class="info-grid">
            <div>
                <span class="info-label">Status Saat Ini</span>
                <span class="status">
                    {{ $statusLabels[strtolower($shipment->status)] ?? ucwords(str_replace('_', ' ', $shipment->status)) }}
                </span>
            </div>

            <div>
                <span class="info-label">Pengirim</span>
                <div class="info-value">{{ $shipment->sender->name ?? '-' }}</div>
            </div>

            <div>
                <span class="info-label">Penerima</span>
                <div class="info-value">{{ $shipment->recipient->name ?? '-' }}</div>
            </div>

            <div>
                <span class="info-label">Perusahaan Ekspedisi</span>
                <div class="info-value">{{ $shipment->carrier->name ?? 'Belum Ditentukan' }}</div>
            </div>

            <div>
                <span class="info-label">Moda Transportasi</span>
                <div class="info-value">
                    {{ $transportModeLabels[strtolower($shipment->transport_mode)] ?? strtoupper($shipment->transport_mode) }}
                </div>
            </div>

            <div>
                <span class="info-label">Perkiraan Tanggal Tiba</span>
                <div class="info-value">
                    {{ $shipment->estimated_delivery_at
                        ? \Carbon\Carbon::parse($shipment->estimated_delivery_at)->locale('id')->translatedFormat('d M Y')
                        : 'Belum Ditentukan' }}
                </div>
            </div>

            <div>
                <span class="info-label">Berat</span>
                <div class="info-value">{{ $shipment->weight ?? '-' }} KG</div>
            </div>

            <div>
                <span class="info-label">Nilai Barang</span>
                <div class="info-value">
                    {{ $shipment->declared_value !== null
                        ? number_format((float) $shipment->declared_value, 2) . ' ' . $shipment->currency
                        : '-' }}
                </div>
            </div>

            <div>
                <span class="info-label">Tanggal Diterima</span>
                <div class="info-value">
                    {{ $shipment->delivered_at
                        ? \Carbon\Carbon::parse($shipment->delivered_at)->locale('id')->translatedFormat('d M Y H:i')
                        : '-' }}
                </div>
            </div>

            <div>
                <span class="info-label">Deskripsi Paket</span>
                <div class="info-value">{{ $shipment->package_description ?? '-' }}</div>
            </div>
        </div>
    </div>

    {{-- DAFTAR BARANG --}}
    <div class="panel">
        <h2>Daftar Barang Pengiriman</h2>

        @if($shipment->items->isNotEmpty())
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:12px;">
                    <thead>
                        <tr style="background:#f2f9ff; color:#58778f;">
                            <th style="padding:12px; text-align:left;">Nama Barang</th>
                            <th style="padding:12px; text-align:left;">Jenis</th>
                            <th style="padding:12px; text-align:center;">Jumlah</th>
                            <th style="padding:12px; text-align:center;">Berat / Unit</th>
                            <th style="padding:12px; text-align:center;">Total Berat</th>
                            <th style="padding:12px; text-align:center;">Volume / Unit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($shipment->items as $item)
                            <tr style="border-bottom:1px solid #edf3f8;">
                                <td style="padding:12px;">
                                    <strong>{{ $item->item_name }}</strong>

                                    @if($item->description)
                                        <div style="color:#829db1; margin-top:4px;">
                                            {{ $item->description }}
                                        </div>
                                    @endif
                                </td>

                                <td style="padding:12px;">{{ $item->cargo_type ?? '-' }}</td>

                                <td style="padding:12px; text-align:center;">
                                    {{ $item->quantity }}
                                </td>

                                <td style="padding:12px; text-align:center;">
                                    {{ $item->weight !== null ? number_format((float) $item->weight, 2) . ' KG' : '-' }}
                                </td>

                                <td style="padding:12px; text-align:center; font-weight:800; color:#218fc5;">
                                    {{ $item->weight !== null
                                        ? number_format((float) $item->weight * $item->quantity, 2) . ' KG'
                                        : '-' }}
                                </td>

                                <td style="padding:12px; text-align:center;">
                                    {{ $item->volume !== null ? number_format((float) $item->volume, 3) . ' m³' : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:15px; padding:13px 16px; background:#f2f9ff; border-radius:11px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;">
                <span style="font-size:12px; color:#58778f; font-weight:800;">
                    Total Berat Pengiriman
                </span>

                <strong style="font-size:14px; color:#218fc5;">
                    {{ number_format((float) $shipment->weight, 2) }} KG
                </strong>
            </div>
        @else
            <p class="empty">Belum ada daftar barang untuk pengiriman ini.</p>
        @endif
    </div>

    {{-- UPDATE STATUS SHIPMENT --}}
    @if($isOperator)
        @if(count($allowedNextStatuses) > 0)
            <div class="panel">
                <h2>Perbarui Status Pengiriman</h2>

                <form action="{{ route('shipments.status', $shipment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="field">
                            <label>Status Selanjutnya</label>
                            <select name="status" required>
                                <option value="">Pilih status selanjutnya</option>
                                @foreach($allowedNextStatuses as $nextStatus)
                                    <option value="{{ $nextStatus }}">
                                        {{ $statusLabels[strtolower($nextStatus)] ?? ucwords(str_replace('_', ' ', $nextStatus)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>Lokasi Saat Ini (opsional)</label>
                            <select name="location_id">
                                <option value="">Pilih lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}">
                                        {{ $location->name }} - {{ $location->country }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field full">
                            <label>Deskripsi Aktivitas</label>
                            <textarea name="description"
                                placeholder="Jelaskan perkembangan pengiriman..."></textarea>
                        </div>

                        <div class="field full">
                            <button class="btn" type="submit">
                                Simpan Perubahan Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <div class="panel">
                <h2>Status Pengiriman</h2>
                <p class="empty">
                    Pengiriman ini telah mencapai status akhir.
                    Tidak ada perubahan status lebih lanjut yang diizinkan.
                </p>
            </div>
        @endif
    @endif

    {{-- RIWAYAT PELACAKAN --}}
    <div class="panel">
        <h2>Riwayat Pelacakan</h2>

        @forelse($shipment->events as $event)
            <div class="timeline">
                <div class="event">
                    <strong>
                        {{ $statusLabels[strtolower($event->status)] ?? ucwords(str_replace('_', ' ', $event->status)) }}
                    </strong>

                    <p>{{ $event->description ?? 'Aktivitas pengiriman tercatat.' }}</p>

                    <small>
                        {{ \Carbon\Carbon::parse($event->event_time)->locale('id')->translatedFormat('d M Y, H:i') }}
                        · {{ $event->location->name ?? 'Lokasi tidak dicantumkan' }}
                        · {{ $event->updatedBy->name ?? 'Sistem' }}
                    </small>
                </div>
            </div>
        @empty
            <p class="empty">Belum ada riwayat pelacakan yang tercatat.</p>
        @endforelse
    </div>

    {{-- EXCEPTION MANAGEMENT --}}
    <div class="panel">
        <h2>Kendala Pengiriman</h2>

        @forelse($shipment->exceptions as $exception)
            @php
                $exceptionStatus = strtolower($exception->status);
                $exceptionType = strtolower($exception->type);
                $exceptionSeverity = strtolower($exception->severity);
            @endphp

            <div class="exception">
                <div class="exception-head">
                    <strong>
                        {{ $exceptionTypeLabels[$exceptionType] ?? ucwords(str_replace('_', ' ', $exceptionType)) }}
                    </strong>

                    <span class="exception-status
                        {{ $exceptionStatus === 'resolved' ? 'resolved' : '' }}
                        {{ $exceptionStatus === 'investigating' ? 'investigating' : '' }}">
                        {{ $exceptionStatusLabels[$exceptionStatus] ?? strtoupper($exceptionStatus) }}
                        ·
                        {{ $severityLabels[$exceptionSeverity] ?? strtoupper($exceptionSeverity) }}
                    </span>
                </div>

                <p>{{ $exception->description }}</p>

                <small>
                    Terdeteksi pada
                    {{ \Carbon\Carbon::parse($exception->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                </small>

                @if($exception->status === 'resolved')
                    <br>
                    <small>
                        Diselesaikan pada
                        {{ $exception->resolved_at
                            ? \Carbon\Carbon::parse($exception->resolved_at)->locale('id')->translatedFormat('d M Y, H:i')
                            : '-' }}
                        oleh {{ $exception->resolvedBy->name ?? 'Pengguna' }}
                    </small>
                @elseif($exception->status === 'investigating')
                    <br>
                    <small>Kendala sedang dalam proses penanganan.</small>
                @else
                    <br>
                    <small>Kendala belum mulai ditangani.</small>
                @endif

                @if($isOperator && $exceptionStatus === 'open')
                    <form class="resolve-form"
                        action="{{ route('shipments.exceptions.investigate', [$shipment, $exception->id]) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-warning" type="submit">
                            Mulai Penanganan
                        </button>
                    </form>
                @elseif($isOperator && $exceptionStatus === 'investigating')
                    <form class="resolve-form"
                        action="{{ route('shipments.exceptions.resolve', [$shipment, $exception->id]) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-green" type="submit">
                            Tandai Selesai
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <p class="empty">
                Belum ada kendala yang tercatat untuk pengiriman ini.
            </p>
        @endforelse

        {{-- FORM LAPOR KENDALA --}}
        @if($isOperator)
            <h2 style="margin-top:25px;">Laporkan Kendala Baru</h2>

            <form action="{{ route('shipments.exceptions.store', $shipment) }}"
                method="POST">
                @csrf

                <div class="form-grid">
                    <div class="field">
                        <label>Jenis Kendala</label>
                        <select name="type" required>
                            <option value="">Pilih jenis kendala</option>
                            <option value="CUSTOMS_HOLD">Tertahan di Bea Cukai</option>
                            <option value="WEATHER_DELAY">Keterlambatan Akibat Cuaca</option>
                            <option value="PORT_CONGESTION">Kepadatan Pelabuhan</option>
                            <option value="DAMAGED">Barang Rusak</option>
                            <option value="MISROUTED">Salah Rute Pengiriman</option>
                            <option value="DOCUMENTATION_ISSUE">Masalah Dokumen</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Tingkat Keparahan</label>
                        <select name="severity" required>
                            <option value="low">Rendah</option>
                            <option value="medium" selected>Sedang</option>
                            <option value="high">Tinggi</option>
                            <option value="critical">Kritis</option>
                        </select>
                    </div>

                    <div class="field full">
                        <label>Deskripsi Kendala</label>
                        <textarea name="description" required
                            placeholder="Jelaskan kendala yang terjadi..."></textarea>
                    </div>

                    <div class="field full">
                        <button type="submit" class="btn">
                            Laporkan Kendala
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>

</div>
@endsection