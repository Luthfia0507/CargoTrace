
@extends('layouts.app')

@section('title', 'Tracking')
@section('page-heading', 'Tracking')

@section('content')

<style>
    .tracking-heading {
        margin-bottom: 25px;
    }

    .tracking-heading h1 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .tracking-heading p {
        color: #829db1;
        font-size: 13px;
        margin-top: 5px;
    }

    .search-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 5px 18px rgba(40,100,140,.04);
    }

    .search-card h3 {
        color: #193d59;
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 7px;
    }

    .search-card p {
        color: #829db1;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .search-form {
        display: flex;
        gap: 12px;
    }

    .search-input {
        flex: 1;
        min-width: 0;
        padding: 13px 16px;
        border: 1px solid #dceaf4;
        border-radius: 11px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #3c5c72;
    }

    .search-input:focus {
        border-color: #58bdeb;
        box-shadow: 0 0 0 3px rgba(88,189,235,.12);
    }

    .search-button {
        border: none;
        border-radius: 11px;
        background: #269ed9;
        color: white;
        padding: 0 24px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s;
    }

    .search-button:hover {
        background: #168dc9;
    }

    .result-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .result-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .result-top small {
        display: block;
        color: #829db1;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .result-top h2 {
        color: #168dc9;
        font-size: 21px;
        font-weight: 900;
    }

    .status-badge {
        display: inline-block;
        background: #e0f3ff;
        color: #168dc9;
        padding: 7px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 900;
        text-transform: capitalize;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .info-item {
        background: #f5faff;
        border-radius: 12px;
        padding: 15px;
    }

    .info-item span {
        display: block;
        color: #829db1;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .info-item strong {
        color: #193d59;
        font-size: 13px;
        font-weight: 900;
        overflow-wrap: anywhere;
    }

    .timeline-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 18px;
        padding: 25px;
    }

    .timeline-card h3 {
        color: #193d59;
        font-size: 17px;
        font-weight: 900;
        margin-bottom: 25px;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 8px;
        bottom: 12px;
        width: 2px;
        background: #dceefa;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 27px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -29px;
        top: 3px;
        width: 17px;
        height: 17px;
        border-radius: 50%;
        background: #269ed9;
        border: 4px solid #dff3ff;
    }

    .timeline-item h4 {
        color: #193d59;
        font-size: 14px;
        font-weight: 900;
        text-transform: capitalize;
        margin-bottom: 5px;
    }

    .timeline-item p {
        color: #64849c;
        font-size: 12px;
        line-height: 1.7;
    }

    .timeline-item small {
        display: block;
        color: #9aafbf;
        font-size: 11px;
        margin-top: 5px;
    }

    .empty-state {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 18px;
        padding: 45px 20px;
        text-align: center;
        color: #829db1;
    }

    .empty-state .empty-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .empty-state h3 {
        color: #193d59;
        font-size: 17px;
        font-weight: 900;
        margin-bottom: 7px;
    }

    .empty-state p {
        font-size: 12px;
    }

    .detail-link {
        display: inline-block;
        margin-top: 20px;
        color: #168dc9;
        font-size: 12px;
        font-weight: 900;
        text-decoration: none;
    }

    .detail-link:hover {
        text-decoration: underline;
    }

    @media(max-width: 750px) {
        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .search-form {
            flex-direction: column;
        }

        .search-button {
            padding: 13px;
        }
    }

    @media(max-width: 450px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="tracking-heading">
    <h1>Shipment Tracking</h1>
    <p>Track your shipment and monitor its delivery progress.</p>
</div>

<div class="search-card">

    <h3>Track Your Shipment</h3>

    <p>Enter your tracking number to see the latest shipment information.</p>

    <form action="{{ route('tracking.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="tracking_number"
            class="search-input"
            placeholder="Example: CT-001"
            value="{{ $trackingNumber }}"
            required
        >

        <button type="submit" class="search-button">
            🔍 Track Shipment
        </button>

    </form>

</div>

@if($searched)

    @if($shipment)

        <div class="result-card">

            <div class="result-top">

                <div>
                    <small>TRACKING NUMBER</small>
                    <h2>{{ $shipment->tracking_number }}</h2>
                </div>

                <span class="status-badge">
                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                </span>

            </div>

            <div class="info-grid">

                <div class="info-item">
                    <span>Transport Mode</span>
                    <strong>{{ ucfirst($shipment->transport_mode ?? '-') }}</strong>
                </div>

                <div class="info-item">
                    <span>Package Description</span>
                    <strong>{{ $shipment->package_description ?: '-' }}</strong>
                </div>

                <div class="info-item">
                    <span>Weight</span>
                    <strong>
                        {{ $shipment->weight !== null ? $shipment->weight . ' kg' : '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <span>Origin Location</span>
                    <strong>Location #{{ $shipment->origin_location_id }}</strong>
                </div>

                <div class="info-item">
                    <span>Destination Location</span>
                    <strong>Location #{{ $shipment->destination_location_id }}</strong>
                </div>

                <div class="info-item">
                    <span>Estimated Delivery</span>
                    <strong>
                        {{ $shipment->estimated_delivery_at
                            ? \Illuminate\Support\Carbon::parse($shipment->estimated_delivery_at)->format('d M Y')
                            : 'Not available' }}
                    </strong>
                </div>

            </div>

            <a href="{{ route('shipments.show', $shipment->id) }}" class="detail-link">
                View Shipment Details →
            </a>

        </div>

        <div class="timeline-card">

            <h3>Shipment History</h3>

            @if($events->count() > 0)

                <div class="timeline">

                    @foreach($events as $event)

                        <div class="timeline-item">

                            <span class="timeline-dot"></span>

                            <h4>
                                {{ ucfirst(str_replace('_', ' ', $event->status)) }}
                            </h4>

                            <p>
                                {{ $event->description ?: 'Shipment status updated.' }}
                            </p>

                            @if($event->location_id)
                                <p>Location ID: {{ $event->location_id }}</p>
                            @endif

                            <small>
                                {{ \Illuminate\Support\Carbon::parse($event->event_time)->format('d M Y, H:i') }}
                            </small>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">🕒</div>
                    <h3>No Tracking History Yet</h3>
                    <p>There are no shipment events recorded for this tracking number.</p>
                </div>

            @endif

        </div>

    @else

        <div class="empty-state">
            <div class="empty-icon">🔎</div>
            <h3>Shipment Not Found</h3>
            <p>
                We couldn't find a shipment with tracking number
                <strong>{{ $trackingNumber }}</strong>.
                Please check the number and try again.
            </p>
        </div>

    @endif

@endif

@endsection
