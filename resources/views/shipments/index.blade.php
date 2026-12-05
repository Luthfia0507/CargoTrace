
@extends('layouts.app')

@section('title', auth()->user()->role?->name === 'customer' ? 'Shipment Tracking' : 'Shipments')
@section('page-heading', auth()->user()->role?->name === 'customer' ? 'Shipment Tracking' : 'Shipments')

@section('content')

@php
    $role = strtolower(auth()->user()->role?->name ?? '');
    $isCustomer = $role === 'customer';
    $canDelete = in_array($role, ['admin', 'operator'], true);
@endphp

<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h1 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .page-heading p {
        color: #829db1;
        font-size: 13px;
        margin-top: 4px;
    }

    .add-btn {
        background: #269ed9;
        color: white;
        text-decoration: none;
        padding: 12px 19px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 900;
        box-shadow: 0 5px 15px rgba(38,158,217,.2);
        white-space: nowrap;
    }

    .panel {
        background: white;
        border: 1px solid #e5eff7;
        border-radius: 20px;
        padding: 23px;
        box-shadow: 0 8px 25px rgba(57,108,145,.055);
        margin-bottom: 20px;
    }

    .notice {
        padding: 13px 16px;
        border-radius: 11px;
        background: #e4f7ed;
        color: #278a69;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .error-notice {
        background: #fff0f0;
        color: #c45d5d;
    }

    .customer-info {
        background: #f2f9ff;
        border: 1px solid #dceef9;
        border-radius: 13px;
        padding: 15px 17px;
        margin-bottom: 20px;
        color: #64849c;
        font-size: 12px;
        line-height: 1.7;
    }

    .customer-info strong {
        color: #193d59;
    }

    .filters {
        display: flex;
        gap: 12px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .filters input,
    .filters select {
        padding: 12px 14px;
        border: 1px solid #dceaf4;
        border-radius: 11px;
        outline: none;
        font-family: inherit;
        color: #3c5c72;
        background: #fbfdff;
        font-size: 12px;
    }

    .filters input {
        flex: 1;
        min-width: 180px;
    }

    .filters select {
        min-width: 160px;
    }

    .filter-btn {
        border: 0;
        background: #e0f3ff;
        color: #218fc5;
        padding: 11px 19px;
        border-radius: 11px;
        font-family: inherit;
        font-weight: 900;
        cursor: pointer;
    }

    .reset {
        display: flex;
        align-items: center;
        color: #829db1;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        padding: 0 8px;
    }

    .table-wrap {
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
        padding: 14px;
        font-size: 10px;
        text-align: left;
        font-weight: 900;
    }

    td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf3f8;
        font-size: 12px;
        font-weight: 700;
        color: #3c5c72;
    }

    .shipment-row {
        cursor: pointer;
        transition: background .2s ease;
    }

    .shipment-row:hover {
        background: #f3faff;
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

    .in_transit, .picked_up {
        background: #d9f2ff;
        color: #188dc7;
    }

    .delivered {
        background: #d9f6e9;
        color: #278a69;
    }

    .delayed {
        background: #ffe5d6;
        color: #c87540;
    }

    .booked {
        background: #e9e5ff;
        color: #7163bc;
    }

    .created, .pending {
        background: #edf1f5;
        color: #73899b;
    }

    .cancelled {
        background: #ffe5e5;
        color: #c45d5d;
    }

    .role-badges {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 900;
    }

    .sender-badge {
        background: #e0f3ff;
        color: #218fc5;
    }

    .recipient-badge {
        background: #e3f7ed;
        color: #278a69;
    }

    .action-cell {
        cursor: default;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .edit-btn {
        display: inline-block;
        background: #e0f3ff;
        color: #218fc5;
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        transition: .2s ease;
    }

    .edit-btn:hover {
        background: #269ed9;
        color: white;
    }

    .delete-btn {
        border: 0;
        background: #fff0f0;
        color: #c45d5d;
        padding: 8px 12px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s ease;
    }

    .delete-btn:hover {
        background: #c45d5d;
        color: white;
    }

    .delete-btn:disabled {
        background: #edf1f5;
        color: #98a9b6;
        cursor: not-allowed;
    }

    .empty {
        padding: 35px;
        text-align: center;
        color: #829db1;
    }

    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #edf3f8;
    }

    .pagination-info {
        color: #829db1;
        font-size: 12px;
        font-weight: 700;
    }

    .pagination-links {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-links a,
    .pagination-links span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        color: #64849c;
        background: #f2f9ff;
        border: 1px solid #e5eff7;
    }

    .pagination-links span.active {
        background: #269ed9;
        color: white;
        border-color: #269ed9;
    }

    .pagination-links span.disabled {
        opacity: .4;
    }

    @media(max-width: 650px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="page-heading">
    <div>
        @if($isCustomer)
            <h1>Shipment Tracking 📦</h1>
            <p>Pantau seluruh pengiriman yang melibatkan akun Anda sebagai pengirim maupun penerima.</p>
        @else
            <h1>Shipment Management 📦</h1>
            <p>Kelola dan pantau seluruh data pengiriman.</p>
        @endif
    </div>

    @if(!$isCustomer)
        <a href="{{ route('shipments.create') }}" class="add-btn">
            + New Shipment
        </a>
    @endif
</div>

@if(session('success'))
    <div class="notice">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="notice error-notice">
        {{ $errors->first() }}
    </div>
@endif

@if($isCustomer)
    <div class="customer-info">
        <strong>Informasi Shipment Anda</strong><br>
        Daftar ini otomatis menampilkan pengiriman yang terhubung dengan akun Anda.
        Label biru menunjukkan posisi Anda sebagai pengirim, sedangkan label hijau
        menunjukkan posisi Anda sebagai penerima.
    </div>
@else
    @include('shipments._tracking')
@endif

<div class="panel">

    @if(!$isCustomer)
        <form action="{{ route('shipments.index') }}" method="GET" class="filters">
            <input
                type="text"
                name="search"
                placeholder="Cari tracking number atau nama customer..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Status</option>

                @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELAYED', 'DELIVERED', 'CANCELLED'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ ucwords(str_replace('_', ' ', strtolower($status))) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="filter-btn">Filter</button>

            <a href="{{ route('shipments.index') }}" class="reset">Reset</a>
        </form>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NOMOR PELACAKAN</th>

                    @if($isCustomer)
                        <th>PERAN ANDA</th>
                    @endif

                    <th>PENGIRIM</th>
                    <th>PENERIMA</th>
                    <th>ASAL</th>
                    <th>TUJUAN</th>
                    <th>PERUSAHAAN EKSPEDISI</th>
                    <th>STATUS</th>

                    @if($canDelete)
                        <th>AKSI</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($shipments as $shipment)
                    @php
                        $statusValue = strtolower($shipment->status ?? 'pending');
                        $statusClass = $statusValue;
                        $statusLabel = ucwords(str_replace('_', ' ', $statusValue));
                        $detailUrl = route('shipments.show', $shipment);
                        $isDelivered = strtoupper($shipment->status ?? '') === 'DELIVERED';

                        $isSender = $isCustomer
                            && $customerId
                            && (int) $shipment->sender_id === (int) $customerId;

                        $isRecipient = $isCustomer
                            && $customerId
                            && (int) $shipment->recipient_id === (int) $customerId;
                    @endphp

                    <tr
                        class="shipment-row"
                        tabindex="0"
                        role="link"
                        aria-label="Lihat detail shipment {{ $shipment->tracking_number }}"
                        onclick="window.location.href='{{ $detailUrl }}'"
                        onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='{{ $detailUrl }}'; }"
                    >
                        <td class="tracking">
                            {{ $shipment->tracking_number }}
                        </td>

                        @if($isCustomer)
                            <td>
                                <div class="role-badges">
                                    @if($isSender)
                                        <span class="role-badge sender-badge">
                                            PENGIRIM
                                        </span>
                                    @endif

                                    @if($isRecipient)
                                        <span class="role-badge recipient-badge">
                                            PENERIMA
                                        </span>
                                    @endif
                                </div>
                            </td>
                        @endif

                        <td>{{ $shipment->sender->name ?? '-' }}</td>
                        <td>{{ $shipment->recipient->name ?? '-' }}</td>
                        <td>{{ $shipment->origin->name ?? '-' }}</td>
                        <td>{{ $shipment->destination->name ?? '-' }}</td>
                        <td>{{ $shipment->carrier->name ?? '-' }}</td>

                        <td>
                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>

                        @if($canDelete)
                            <td class="action-cell" onclick="event.stopPropagation()">
                                <div class="action-buttons">
                                    <a
                                        href="{{ route('shipments.edit', $shipment) }}"
                                        class="edit-btn"
                                        onclick="event.stopPropagation()"
                                    >
                                        Edit
                                    </a>

                                    @if($isDelivered)
                                        <button
                                            type="button"
                                            class="delete-btn"
                                            disabled
                                            title="Shipment yang sudah Delivered tidak dapat dihapus"
                                        >
                                            Protected
                                        </button>
                                    @else
                                        <form
                                            action="{{ route('shipments.destroy', $shipment) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus shipment {{ $shipment->tracking_number }}? Data yang dihapus tidak dapat dikembalikan.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ ($isCustomer ? 8 : 7) + ($canDelete ? 1 : 0) }}" class="empty">
                            @if($isCustomer)
                                Belum ada pengiriman yang terhubung dengan akun Anda.
                            @else
                                Data pengiriman tidak ditemukan.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <div class="pagination-info">
            Menampilkan {{ $shipments->firstItem() ?? 0 }}
            sampai {{ $shipments->lastItem() ?? 0 }}
            dari {{ $shipments->total() }} pengiriman
        </div>

        <div class="pagination-links">
            @if ($shipments->onFirstPage())
                <span class="disabled">« Previous</span>
            @else
                <a href="{{ $shipments->previousPageUrl() }}">« Previous</a>
            @endif

            @foreach ($shipments->getUrlRange(1, $shipments->lastPage()) as $page => $url)
                @if ($page == $shipments->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($shipments->hasMorePages())
                <a href="{{ $shipments->nextPageUrl() }}">Next »</a>
            @else
                <span class="disabled">Next »</span>
            @endif
        </div>
    </div>
</div>

@endsection
