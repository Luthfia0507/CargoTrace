
@extends('layouts.app')

@section('title', 'Detail Kendala')
@section('page-heading', 'Detail Kendala Pengiriman')

@push('styles')
<style>
.exception-detail{max-width:850px;margin:auto;color:#58778f}
.exception-detail .panel{background:white;border:1px solid #e5eff7;border-radius:17px;padding:25px;box-shadow:0 8px 25px rgba(57,108,145,.045)}
.exception-detail h2{color:#193d59;font-size:18px;font-weight:900;margin-bottom:20px}
.exception-detail .item{padding:13px 0;border-bottom:1px solid #edf3f8}
.exception-detail .label{font-size:10px;color:#829db1;font-weight:900;text-transform:uppercase;margin-bottom:6px}
.exception-detail .value{font-size:13px;color:#3c5c72;font-weight:700;overflow-wrap:anywhere}
.exception-detail .actions{display:flex;gap:10px;margin-top:22px;flex-wrap:wrap}
.exception-detail .btn{padding:10px 16px;border-radius:9px;text-decoration:none;border:0;font-size:11px;font-weight:900;cursor:pointer}
.exception-detail .edit{background:#fff1c9;color:#a8791e}
.exception-detail .back{background:#e2f4ff;color:#218fc5}
</style>
@endpush

@section('content')
@php
    $typeLabels = [
        'customs_hold'=>'Tertahan di Bea Cukai',
        'weather_delay'=>'Keterlambatan Akibat Cuaca',
        'port_congestion'=>'Kepadatan Pelabuhan',
        'damaged'=>'Barang Rusak',
        'misrouted'=>'Salah Rute Pengiriman',
        'documentation_issue'=>'Masalah Dokumen',
    ];
    $statusLabels = [
        'open'=>'Belum Ditangani',
        'investigating'=>'Sedang Ditangani',
        'resolved'=>'Selesai',
    ];
    $severityLabels = [
        'low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi','critical'=>'Kritis',
    ];
@endphp

<div class="exception-detail">
    @if(session('success'))
        <p style="background:#d9f6e9;color:#278a69;padding:12px;border-radius:9px">{{ session('success') }}</p>
    @endif

    <div class="panel">
        <h2>Informasi Exception</h2>

        <div class="item">
            <div class="label">Tracking Number</div>
            <div class="value">{{ $exception->tracking_number }}</div>
        </div>
        <div class="item">
            <div class="label">Jenis Kendala</div>
            <div class="value">{{ $typeLabels[strtolower($exception->type)] ?? $exception->type }}</div>
        </div>
        <div class="item">
            <div class="label">Deskripsi</div>
            <div class="value">{{ $exception->description }}</div>
        </div>
        <div class="item">
            <div class="label">Severity</div>
            <div class="value">{{ $severityLabels[strtolower($exception->severity)] ?? $exception->severity }}</div>
        </div>
        <div class="item">
            <div class="label">Status</div>
            <div class="value">{{ $statusLabels[strtolower($exception->status)] ?? $exception->status }}</div>
        </div>
        <div class="item">
            <div class="label">Waktu Deteksi</div>
            <div class="value">{{ $exception->created_at ? \Carbon\Carbon::parse($exception->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}</div>
        </div>
        <div class="item">
            <div class="label">Waktu Selesai</div>
            <div class="value">{{ $exception->resolved_at ? \Carbon\Carbon::parse($exception->resolved_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}</div>
        </div>

        <div class="actions">
            <a href="{{ route('exceptions.edit', $exception->id) }}" class="btn edit">Edit Exception</a>
            <a href="{{ route('shipments.show', $exception->shipment_id) }}" class="btn back">Lihat Shipment</a>
            <a href="{{ route('exceptions.index') }}" class="btn back">Kembali</a>
        </div>
    </div>
</div>
@endsection
