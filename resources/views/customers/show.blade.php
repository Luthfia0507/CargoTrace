@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page-heading', 'Detail Pelanggan')

@section('content')

<style>
    .detail-card {
        background:white;
        border:1px solid #e4eff7;
        border-radius:16px;
        padding:25px;
        margin-bottom:22px;
    }

    .detail-card h2 {
        color:#193d59;
        font-size:21px;
        font-weight:900;
        margin-bottom:20px;
    }

    .detail-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
    }

    .detail-label {
        color:#829db1;
        font-size:11px;
        text-transform:uppercase;
        font-weight:900;
        margin-bottom:6px;
    }

    .detail-value {
        color:#365a73;
        font-size:14px;
        overflow-wrap:anywhere;
    }

    .back-btn, .edit-btn {
        display:inline-block;
        padding:11px 16px;
        border-radius:9px;
        text-decoration:none;
        font-size:12px;
        font-weight:900;
        margin-right:7px;
    }

    .back-btn { background:#eef5fa;color:#52758f; }
    .edit-btn { background:#269ed9;color:white; }

    .account-status {
        display:inline-block;
        padding:6px 10px;
        border-radius:20px;
        background:#e0f7eb;
        color:#278a69;
        font-size:11px;
        font-weight:900;
    }

    .shipment-table {
        width:100%;
        border-collapse:collapse;
        min-width:550px;
    }

    .shipment-table th {
        background:#f3f8ff;
        color:#7896aa;
        padding:12px;
        text-align:left;
        font-size:11px;
    }

    .shipment-table td {
        padding:13px 12px;
        border-bottom:1px solid #edf3f8;
        color:#52758f;
        font-size:13px;
    }

    .shipment-table a {
        color:#168dc9;
        font-weight:800;
        text-decoration:none;
    }

    .table-wrap { overflow-x:auto; }

    @media(max-width:600px) {
        .detail-grid { grid-template-columns:1fr; }
    }
</style>

<div style="margin-bottom:20px;">
    <a href="{{ route('customers.index') }}" class="back-btn">← Kembali</a>
    <a href="{{ route('customers.edit', $customer) }}" class="edit-btn">Edit Customer</a>
</div>

<div class="detail-card">
    <h2>Informasi Customer</h2>

    <div class="detail-grid">
        <div>
            <div class="detail-label">Nama Pelanggan</div>
            <div class="detail-value">{{ $customer->name }}</div>
        </div>

        <div>
            <div class="detail-label">Email Kontak</div>
            <div class="detail-value">{{ $customer->email ?? '-' }}</div>
        </div>

        <div>
            <div class="detail-label">Nomor Telepon</div>
            <div class="detail-value">{{ $customer->phone ?? '-' }}</div>
        </div>

        <div>
            <div class="detail-label">Perusahaan</div>
            <div class="detail-value">{{ $customer->company ?? '-' }}</div>
        </div>

        <div>
            <div class="detail-label">Negara</div>
            <div class="detail-value">{{ $customer->country }}</div>
        </div>

        <div style="grid-column:1/-1;">
            <div class="detail-label">Alamat</div>
            <div class="detail-value">{{ $customer->address ?? '-' }}</div>
        </div>
    </div>
</div>

<div class="detail-card">
    <h2>Informasi Akun Login</h2>

    @if($customer->user)
        <div class="detail-grid">
            <div>
                <div class="detail-label">Status Akun</div>
                <div class="detail-value">
                    <span class="account-status">Aktif</span>
                </div>
            </div>

            <div>
                <div class="detail-label">Username Login</div>
                <div class="detail-value">
                    <strong>{{ $customer->user->username ?? '-' }}</strong>
                </div>
            </div>

            <div>
                <div class="detail-label">Email Login Internal</div>
                <div class="detail-value">{{ $customer->user->email }}</div>
            </div>

            <div>
                <div class="detail-label">Password</div>
                <div class="detail-value">
                    Tidak ditampilkan demi keamanan. Admin dapat melakukan reset password melalui halaman Edit.
                </div>
            </div>
        </div>
    @else
        <p style="color:#c87540;font-size:13px;">
            Customer ini belum memiliki akun login.
        </p>
    @endif
</div>

<div class="detail-card">
    <h2>Riwayat Pengiriman Terkait</h2>

    @if($shipments->count())
        <div class="table-wrap">
            <table class="shipment-table">
                <thead>
                    <tr>
                        <th>Nomor Pelacakan</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($shipments as $shipment)
                        <tr>
                            <td>
                                <a href="{{ route('shipments.show', $shipment->id) }}">
                                    {{ $shipment->tracking_number }}
                                </a>
                            </td>

                            <td>
                                @if($shipment->sender_id == $customer->id)
                                    Pengirim
                                @endif

                                @if($shipment->sender_id == $customer->id && $shipment->recipient_id == $customer->id)
                                    /
                                @endif

                                @if($shipment->recipient_id == $customer->id)
                                    Penerima
                                @endif
                            </td>

                            <td>{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</td>

                            <td>
                                {{ $shipment->created_at ? \Carbon\Carbon::parse($shipment->created_at)->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:18px;">
            {{ $shipments->links() }}
        </div>
    @else
        <p style="color:#829db1;font-size:13px;">
            Belum ada pengiriman yang terkait dengan pelanggan ini.
        </p>
    @endif
</div>

@endsection