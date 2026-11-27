
@extends('layouts.app')

@section('title', 'Shipments')
@section('page-heading', 'Shipments')

@section('content')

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

    .add-btn:hover {
        background: #168bc5;
    }

    .panel {
        background: white;
        border: 1px solid #e5eff7;
        border-radius: 20px;
        padding: 23px;
        box-shadow: 0 8px 25px rgba(57,108,145,.055);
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

    .filters input:focus,
    .filters select:focus {
        border-color: #58bdeb;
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

    .in_transit {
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

    .created,
    .pending {
        background: #edf1f5;
        color: #73899b;
    }

    .picked_up {
        background: #e0f3ff;
        color: #218fc5;
    }

    .cancelled {
        background: #ffe5e5;
        color: #c45d5d;
    }

    .detail {
        text-decoration: none;
        color: #269ed9;
        font-weight: 900;
    }

    .detail:hover {
        color: #168bc5;
    }

    .empty {
        padding: 35px;
        text-align: center;
        color: #829db1;
    }

    .pagination {
        margin-top: 20px;
    }

    @media(max-width: 650px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="page-heading">
    <div>
        <h1>Shipment Management 📦</h1>
        <p>Kelola dan pantau seluruh data pengiriman.</p>
    </div>

    @if(auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'operator']))
        <a href="{{ route('shipments.create') }}" class="add-btn">
            + New Shipment
        </a>
    @endif
</div>

@if(session('success'))
    <div class="notice">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="notice error-notice">
        {{ $errors->first() }}
    </div>
@endif

@include('shipments._tracking')

<div class="panel">

    <form action="{{ route('shipments.index') }}" method="GET" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Cari tracking number atau nama customer..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Status</option>

            @php
                $statusLabels = [
                    'CREATED' => 'Dibuat',
                    'BOOKED' => 'Dipesan',
                    'PICKED_UP' => 'Telah Dijemput',
                    'IN_TRANSIT' => 'Dalam Perjalanan',
                    'DELAYED' => 'Tertunda',
                    'DELIVERED' => 'Telah Diterima',
                    'CANCELLED' => 'Dibatalkan',
                ];
            @endphp

            @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELAYED', 'DELIVERED', 'CANCELLED'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucwords(str_replace('_', ' ', strtolower($status))) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="filter-btn">Filter</button>

        <a href="{{ route('shipments.index') }}" class="reset">Reset</a>

    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NOMOR PELACAKAN</th>
                    <th>PENGIRIM</th>
                    <th>PENERIMA</th>
                    <th>ASAL</th>
                    <th>TUJUAN</th>
                    <th>PERUSAHAAN EKSPEDISI</th>
                    <th>STATUS</th>
                    <th>DETAIL</th>
                </tr>
            </thead>

            <tbody>
                @forelse($shipments as $shipment)

                    @php
                        $statusValue = strtolower($shipment->status ?? 'pending');
                        $statusClass = $statusValue;
                        $statusLabel = ucwords(str_replace('_', ' ', $statusValue));
                    @endphp

                    <tr>
                        <td class="tracking">
                            {{ $shipment->tracking_number }}
                        </td>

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

                        <td>
                            <a href="{{ route('shipments.show', $shipment) }}" class="detail">
                                View
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Data pengiriman tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $shipments->links() }}
    </div>

</div>

@endsection
