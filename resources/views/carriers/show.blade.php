
@extends('layouts.app')

@section('title', 'Detail Ekspedisi')
@section('page-heading', 'Detail Ekspedisi')

@push('styles')
<style>
.carrier-detail { max-width:850px; }
.detail-card { background:white; border:1px solid #e8eff5; border-radius:13px; padding:25px; }
.detail-top { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:25px; }
.detail-top h2 { margin:0 0 5px; color:#334155; font-size:21px; }
.detail-top p { margin:0; color:#8492a6; font-size:13px; }
.detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:22px; }
.detail-item label { display:block; color:#94a3b8; font-size:11px; text-transform:uppercase; margin-bottom:7px; }
.detail-item div { color:#334155; font-size:14px; font-weight:600; overflow-wrap:anywhere; }
.detail-actions { display:flex; gap:10px; margin-top:27px; }
.detail-btn { padding:10px 16px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700; }
.primary { background:#62b6e8; color:white; }
.secondary { background:#f1f5f9; color:#64748b; }
.status { padding:5px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.active { background:#e5f8ef; color:#29976a; }
.inactive { background:#f1f3f5; color:#7b8794; }
@media(max-width:600px) { .detail-grid { grid-template-columns:1fr; } .detail-top { align-items:flex-start; flex-direction:column; } }
</style>
@endpush

@section('content')
<div class="carrier-detail">
    <div class="detail-card">
        <div class="detail-top">
            <div>
                <h2>{{ $carrier->name }}</h2>
                <p>Profil dan informasi kontak ekspedisi</p>
            </div>
            <span class="status {{ $carrier->is_active ? 'active' : 'inactive' }}">
                {{ $carrier->is_active ? 'Aktif' : 'Tidak Aktif' }}
            </span>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Kode Ekspedisi</label>
                <div>{{ $carrier->code }}</div>
            </div>
            <div class="detail-item">
                <label>Email Kontak</label>
                <div>{{ $carrier->contact_email ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <label>Nomor Telepon</label>
                <div>{{ $carrier->phone ?: '-' }}</div>
            </div>
            <div class="detail-item">
                <label>Website</label>
                <div>
                    @if($carrier->website)
                        <a href="{{ $carrier->website }}" target="_blank" rel="noopener noreferrer">
                            {{ $carrier->website }}
                        </a>
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <label>Terdaftar Pada</label>
                <div>{{ $carrier->created_at?->format('d M Y, H:i') ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <label>Jumlah Pengiriman Terkait</label>
                <div>{{ $carrier->shipments()->count() }}</div>
            </div>
        </div>

        <div class="detail-actions">
            <a href="{{ route('carriers.index') }}" class="detail-btn secondary">back</a>
            <a href="{{ route('carriers.edit', $carrier) }}" class="detail-btn primary">Edit Carriers</a>
        </div>
    </div>
</div>
@endsection
