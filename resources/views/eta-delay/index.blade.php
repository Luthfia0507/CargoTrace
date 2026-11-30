
@extends('layouts.app')

@section('title', 'ETA & Delay')
@section('page-heading', 'ETA & Delay Monitoring')

@section('content')

<style>
    .eta-page {
        color: #334155;
    }

    .eta-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .eta-stat {
        background: #ffffff;
        border: 1px solid #e2eaf3;
        border-radius: 14px;
        padding: 18px;
    }

    .eta-stat small {
        color: #64748b;
        display: block;
        margin-bottom: 8px;
    }

    .eta-stat strong {
        font-size: 25px;
        color: #1e293b;
    }

    .eta-panel {
        background: #ffffff;
        border: 1px solid #e2eaf3;
        border-radius: 14px;
        padding: 20px;
    }

    .eta-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .eta-filters input,
    .eta-filters select {
        border: 1px solid #dbe5ef;
        border-radius: 8px;
        padding: 9px 12px;
        color: #334155;
        background: #fff;
    }

    .eta-button {
        border: none;
        background: #69a9df;
        color: white;
        padding: 9px 16px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
    }

    .eta-button:hover {
        background: #4d91ca;
        color: white;
    }

    .eta-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .eta-table th {
        text-align: left;
        background: #f0f7fd;
        color: #53677e;
        font-size: 12px;
        padding: 13px;
        white-space: nowrap;
    }

    .eta-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf1f5;
        font-size: 13px;
        vertical-align: middle;
    }

    .eta-table tr:hover td {
        background: #f9fcff;
    }

    .eta-tracking {
        font-weight: 700;
        color: #4389c2;
        text-decoration: none;
    }

    .eta-tracking:hover {
        text-decoration: underline;
    }

    .eta-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .eta-low {
        background: #fff4d6;
        color: #a36b00;
    }

    .eta-medium {
        background: #ffead5;
        color: #b45309;
    }

    .eta-high {
        background: #fee2e2;
        color: #b91c1c;
    }

    .eta-normal {
        background: #dcfce7;
        color: #15803d;
    }

    .eta-neutral {
        background: #edf2f7;
        color: #64748b;
    }

    .eta-muted {
        color: #94a3b8;
    }

    .eta-message {
        color: #64748b;
        font-size: 11px;
        margin-top: 5px;
        max-width: 220px;
        line-height: 1.5;
    }

    .eta-pagination {
        margin-top: 18px;
    }

    .eta-info {
        background: #f0f7fd;
        border: 1px solid #dcecf8;
        color: #52718d;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 12px;
        margin-bottom: 18px;
        line-height: 1.6;
    }

    @media(max-width: 900px) {
        .eta-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 550px) {
        .eta-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="eta-page">

    {{-- STATISTICS --}}
    <div class="eta-stats">

        <div class="eta-stat">
            <small>Total Shipment</small>
            <strong>{{ $statistics['total'] }}</strong>
        </div>

        <div class="eta-stat">
            <small>Delayed</small>
            <strong style="color:#dc6b6b;">
                {{ $statistics['delayed'] }}
            </strong>
        </div>

        <div class="eta-stat">
            <small>On Schedule</small>
            <strong style="color:#26966b;">
                {{ $statistics['on_time'] }}
            </strong>
        </div>

        <div class="eta-stat">
            <small>Data Incomplete</small>
            <strong style="color:#8b9aab;">
                {{ $statistics['unavailable'] }}
            </strong>
        </div>

    </div>

    <div class="eta-panel">

        <div class="eta-info">
            <strong>ETA & Delay Monitoring</strong><br>
            Sistem membandingkan jadwal kedatangan dengan estimasi,
            waktu kedatangan aktual, atau waktu pemantauan saat ini
            untuk shipment yang belum selesai.
        </div>

        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('eta-delay.index') }}"
              class="eta-filters">

            <input
                type="text"
                name="search"
                placeholder="Search tracking number..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Status</option>

                @foreach([
                    'pending',
                    'created',
                    'booked',
                    'picked_up',
                    'in_transit',
                    'delayed',
                    'delivered'
                ] as $status)

                    <option
                        value="{{ $status }}"
                        @selected(request('status') === $status)
                    >
                        {{ strtoupper(str_replace('_', ' ', $status)) }}
                    </option>

                @endforeach
            </select>

            <button type="submit" class="eta-button">
                Search
            </button>

            <a href="{{ route('eta-delay.index') }}"
               class="eta-button"
               style="background:#e8eef5;color:#526579;">
                Reset
            </a>

        </form>

        {{-- TABLE --}}
        <div style="overflow-x:auto;">

            <table class="eta-table">

                <thead>
                    <tr>
                        <th>Tracking Number</th>
                        <th>Destination</th>
                        <th>Expected Arrival</th>
                        <th>ETA / Actual</th>
                        <th>Delay Duration</th>
                        <th>Severity</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($shipments as $shipment)

                        @php
                            $analysis = $shipment->eta_analysis;
                        @endphp

                        <tr>

                            {{-- TRACKING --}}
                            <td>
                                <a class="eta-tracking"
                                   href="{{ route('shipments.show', $shipment->id) }}">
                                    {{ $shipment->tracking_number }}
                                </a>

                                <div class="eta-muted" style="margin-top:4px;">
                                    {{ strtoupper($shipment->status) }}
                                </div>
                            </td>

                            {{-- DESTINATION --}}
                            <td>
                                {{ $shipment->destination?->name ?? '-' }}
                            </td>

                            {{-- EXPECTED ARRIVAL --}}
                            <td>
                                @if($analysis['expected_arrival'])
                                    {{ $analysis['expected_arrival']->format('d M Y, H:i') }}
                                @else
                                    <span class="eta-muted">
                                        Not available
                                    </span>
                                @endif
                            </td>

                            {{-- ETA / ACTUAL --}}
                            <td>
                                @if($analysis['comparison_time'])

                                    {{ $analysis['comparison_time']->format('d M Y, H:i') }}

                                    <div class="eta-muted" style="margin-top:4px;">

                                        @if($analysis['basis'] === 'actual')
                                            Actual arrival
                                        @elseif($analysis['basis'] === 'current')
                                            Current monitoring time
                                        @else
                                            Estimated arrival
                                        @endif

                                    </div>

                                    <div class="eta-message">
                                        {{ $analysis['message'] }}
                                    </div>

                                @else
                                    <span class="eta-muted">
                                        Not available
                                    </span>
                                @endif
                            </td>

                            {{-- DELAY DURATION --}}
                            <td>
                                @if(!$analysis['available'])

                                    <span class="eta-muted">-</span>

                                @elseif($analysis['is_delayed'])

                                    {{ intdiv($analysis['delay_minutes'], 60) }} jam
                                    {{ $analysis['delay_minutes'] % 60 }} menit

                                @else

                                    <span style="color:#26966b;">
                                        0 jam
                                    </span>

                                @endif
                            </td>

                            {{-- SEVERITY --}}
                            <td>

                                @if(!$analysis['available'])

                                    <span class="eta-badge eta-neutral">
                                        NO DATA
                                    </span>

                                @elseif(!$analysis['is_delayed'])

                                    <span class="eta-badge eta-normal">
                                        ON TIME
                                    </span>

                                @else

                                    <span class="eta-badge
                                        {{ $analysis['severity'] === 'LOW' ? 'eta-low' : '' }}
                                        {{ $analysis['severity'] === 'MEDIUM' ? 'eta-medium' : '' }}
                                        {{ $analysis['severity'] === 'HIGH' ? 'eta-high' : '' }}">
                                        {{ $analysis['severity'] }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                style="text-align:center;padding:35px;color:#94a3b8;">
                                No shipment data found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="eta-pagination">
            {{ $shipments->links() }}
        </div>

    </div>

</div>

@endsection
