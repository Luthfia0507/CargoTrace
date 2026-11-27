
<style>
    .tracking-panel {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 18px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(40,100,140,.04);
    }

    .tracking-panel h3 {
        color: #193d59;
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 7px;
    }

    .tracking-panel > p {
        color: #829db1;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .tracking-search-form {
        display: flex;
        gap: 12px;
    }

    .tracking-search-input {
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

    .tracking-search-input:focus {
        border-color: #58bdeb;
        box-shadow: 0 0 0 3px rgba(88,189,235,.12);
    }

    .tracking-search-button {
        border: none;
        border-radius: 11px;
        background: #269ed9;
        color: white;
        padding: 0 22px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
    }

    .tracking-search-button:hover {
        background: #168dc9;
    }

    .tracking-result {
        margin-top: 22px;
        padding-top: 22px;
        border-top: 1px solid #edf3f8;
    }

    .tracking-result-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .tracking-result-top small {
        display: block;
        color: #829db1;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .tracking-result-top h2 {
        color: #168dc9;
        font-size: 20px;
        font-weight: 900;
    }

    .tracking-status {
        display: inline-block;
        background: #e0f3ff;
        color: #168dc9;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 900;
    }

    .tracking-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .tracking-info-item {
        background: #f5faff;
        border-radius: 12px;
        padding: 14px;
        min-width: 0;
    }

    .tracking-info-item span {
        display: block;
        color: #829db1;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .tracking-info-item strong {
        color: #193d59;
        font-size: 13px;
        font-weight: 900;
        overflow-wrap: anywhere;
    }

    .tracking-history {
        margin-top: 22px;
    }

    .tracking-history h4 {
        color: #193d59;
        font-size: 15px;
        font-weight: 900;
        margin-bottom: 18px;
    }

    .tracking-timeline {
        position: relative;
        padding-left: 28px;
    }

    .tracking-timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 8px;
        bottom: 10px;
        width: 2px;
        background: #dceefa;
    }

    .tracking-event {
        position: relative;
        padding-bottom: 22px;
    }

    .tracking-event:last-child {
        padding-bottom: 0;
    }

    .tracking-event-dot {
        position: absolute;
        left: -27px;
        top: 3px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #269ed9;
        border: 4px solid #dff3ff;
    }

    .tracking-event h5 {
        color: #193d59;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 5px;
    }

    .tracking-event p {
        color: #64849c;
        font-size: 12px;
        line-height: 1.6;
    }

    .tracking-event small {
        display: block;
        color: #9aafbf;
        font-size: 11px;
        margin-top: 5px;
    }

    .tracking-empty {
        margin-top: 20px;
        padding: 22px;
        border-radius: 12px;
        background: #f5faff;
        text-align: center;
        color: #829db1;
        font-size: 12px;
    }

    .tracking-detail-link {
        display: inline-block;
        margin-top: 18px;
        color: #168dc9;
        font-size: 12px;
        font-weight: 900;
        text-decoration: none;
    }

    .tracking-detail-link:hover {
        text-decoration: underline;
    }

    @media(max-width: 750px) {
        .tracking-info-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .tracking-search-form {
            flex-direction: column;
        }

        .tracking-search-button {
            padding: 13px;
        }
    }

    @media(max-width: 450px) {
        .tracking-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="tracking-panel">

    <h3>🔎 Lacak Pengiriman</h3>
    <p>Masukkan nomor resi untuk melihat informasi dan riwayat perjalanan pengiriman.</p>

    <form action="{{ route('shipments.index') }}" method="GET" class="tracking-search-form">

        <input
            type="text"
            name="tracking_number"
            class="tracking-search-input"
            placeholder="Contoh: CT-001"
            value="{{ $trackingNumber }}"
            required
        >

        <button type="submit" class="tracking-search-button">
            Cari Pengiriman
        </button>

    </form>

    @if($trackingSearched)

        @if($trackedShipment)

            @php
                $trackingStatusLabels = [
                    'CREATED' => 'Dibuat',
                    'BOOKED' => 'Dipesan',
                    'PICKED_UP' => 'Telah Dijemput',
                    'IN_TRANSIT' => 'Dalam Perjalanan',
                    'DELAYED' => 'Tertunda',
                    'DELIVERED' => 'Telah Diterima',
                    'CANCELLED' => 'Dibatalkan',
                ];

                $currentTrackingStatus = strtoupper($trackedShipment->status ?? '');

                $transportLabels = [
                    'air' => 'Udara',
                    'sea' => 'Laut',
                    'land' => 'Darat',
                    'road' => 'Darat',
                    'rail' => 'Kereta',
                ];
            @endphp

            <div class="tracking-result">

                <div class="tracking-result-top">
                    <div>
                        <small>NOMOR RESI</small>
                        <h2>{{ $trackedShipment->tracking_number }}</h2>
                    </div>

                    <span class="tracking-status">
                        {{ $trackingStatusLabels[$currentTrackingStatus] ?? $trackedShipment->status }}
                    </span>
                </div>

                <div class="tracking-info-grid">

                    <div class="tracking-info-item">
                        <span>Pengirim</span>
                        <strong>{{ $trackedShipment->sender->name ?? '-' }}</strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Penerima</span>
                        <strong>{{ $trackedShipment->recipient->name ?? '-' }}</strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Transportasi</span>
                        <strong>
                            {{ $transportLabels[strtolower($trackedShipment->transport_mode ?? '')] ?? ($trackedShipment->transport_mode ?? '-') }}
                        </strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Deskripsi Paket</span>
                        <strong>{{ $trackedShipment->package_description ?: '-' }}</strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Berat</span>
                        <strong>
                            {{ $trackedShipment->weight !== null ? $trackedShipment->weight . ' kg' : '-' }}
                        </strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Lokasi Asal</span>
                        <strong>{{ $trackedShipment->origin->name ?? '-' }}</strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Lokasi Tujuan</span>
                        <strong>{{ $trackedShipment->destination->name ?? '-' }}</strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Estimasi Pengiriman</span>
                        <strong>
                            {{ $trackedShipment->estimated_delivery_at
                                ? \Illuminate\Support\Carbon::parse($trackedShipment->estimated_delivery_at)->format('d M Y')
                                : 'Belum tersedia' }}
                        </strong>
                    </div>

                    <div class="tracking-info-item">
                        <span>Perusahaan Ekspedisi</span>
                        <strong>{{ $trackedShipment->carrier->name ?? '-' }}</strong>
                    </div>

                </div>

                <a
                    href="{{ route('shipments.show', $trackedShipment->id) }}"
                    class="tracking-detail-link"
                >
                    View Shipment Details →
                </a>

                <div class="tracking-history">

                    <h4>Riwayat Pengiriman</h4>

                    @if($trackingEvents->count() > 0)

                        <div class="tracking-timeline">

                            @foreach($trackingEvents as $event)

                                @php
                                    $eventStatus = strtoupper($event->status ?? '');
                                @endphp

                                <div class="tracking-event">

                                    <span class="tracking-event-dot"></span>

                                    <h5>
                                        {{ $trackingStatusLabels[$eventStatus] ?? $event->status }}
                                    </h5>

                                    <p>
                                        {{ $event->description ?: 'Status pengiriman telah diperbarui.' }}
                                    </p>

                                    @if($event->location_id)
                                        <p>ID Lokasi: {{ $event->location_id }}</p>
                                    @endif

                                    <small>
                                        {{ \Illuminate\Support\Carbon::parse($event->event_time)->format('d M Y, H:i') }}
                                    </small>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="tracking-empty">
                            Belum ada riwayat perjalanan untuk pengiriman ini.
                        </div>

                    @endif

                </div>

            </div>

        @else

            <div class="tracking-empty">
                <strong>Pengiriman tidak ditemukan.</strong>
                <p>Periksa kembali nomor resi yang kamu masukkan.</p>
            </div>

        @endif

    @endif

</div>
