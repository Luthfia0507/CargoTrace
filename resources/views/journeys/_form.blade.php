
@php
    $editing = $editing ?? false;
    $leg = $leg ?? null;

    $sequence = $leg->sequence ?? $nextSequence ?? 1;
    $isFirstLeg = (int) $sequence === 1;

    $dateValue = function ($value) {
        return $value
            ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i')
            : '';
    };

    $transportModes = [
        'land' => 'Darat',
        'sea' => 'Laut',
        'air' => 'Udara',
    ];

    $selectedMode = old('transport_mode', $leg->transport_mode ?? 'land');
@endphp

<style>
    .journey-form-card {
        background: #fff;
        border: 1px solid #e1edf7;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(38, 100, 145, .06);
    }

    .journey-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .journey-form-card .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .journey-form-card .form-group label {
        color: #193d59;
        font-size: 13px;
        font-weight: 700;
    }

    .journey-form-card .form-group input,
    .journey-form-card .form-group select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #cfe3f1;
        border-radius: 9px;
        background: #fafdff;
        color: #294b65;
        font-size: 13px;
        outline: none;
        transition: .2s ease;
        box-sizing: border-box;
    }

    .journey-form-card .form-group input:focus,
    .journey-form-card .form-group select:focus {
        border-color: #58bdeb;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(88, 189, 235, .15);
    }

    .journey-form-card .form-group input[readonly] {
        background: #edf6fc;
        color: #648198;
        cursor: not-allowed;
    }

    .journey-form-card .form-group small {
        color: #8298a9;
        font-size: 11px;
        line-height: 1.5;
    }

    .journey-form-card .form-group small[style*="color"] {
        color: #d9534f !important;
        font-weight: 600;
    }

    .journey-subtitle {
        margin: 28px 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5eff7;
        color: #193d59;
        font-size: 15px;
        font-weight: 800;
    }

    .journey-form-card .map-info {
        padding: 14px 16px;
        border: 1px solid #cce8f8;
        border-radius: 10px;
        background: #eff9ff;
        color: #52738c;
        font-size: 12px;
        line-height: 1.7;
    }

    .journey-form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #e8f0f6;
    }

    .journey-form-card .journey-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 10px 22px;
        border: none;
        border-radius: 9px;
        background: #269ed9;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .journey-form-card .journey-button:hover {
        background: #1688c1;
        box-shadow: 0 4px 12px rgba(38, 158, 217, .22);
        transform: translateY(-1px);
    }

    .journey-form-card .journey-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 10px 20px;
        border: 1px solid #d8e5ef;
        border-radius: 9px;
        background: #f5f8fb;
        color: #61798c;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .journey-form-card .journey-cancel:hover {
        background: #eaf1f7;
        color: #193d59;
    }

    @media (max-width: 700px) {
        .journey-form-card {
            padding: 17px;
        }

        .journey-form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .journey-form-actions {
            flex-wrap: wrap;
        }

        .journey-form-actions > * {
            flex: 1;
        }
    }
</style>

<div class="journey-form-card">
    <form action="{{ $action }}" method="POST">
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <div class="journey-form-grid">
            <div class="form-group">
                <label>Urutan Tahapan</label>
                <input type="number" value="{{ $sequence }}" readonly>
                <small>Urutan diatur otomatis oleh sistem.</small>
            </div>

            <div class="form-group">
                <label>Moda Transportasi</label>
                <select name="transport_mode" required>
                    @foreach($transportModes as $value => $label)
                        <option value="{{ $value }}" @selected($selectedMode === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('transport_mode')
                    <small style="color:#d9534f">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Carrier</label>
                <select name="carrier_id">
                    <option value="">Pilih Carrier</option>
                    @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}"
                            @selected(old('carrier_id', $leg->carrier_id ?? '') == $carrier->id)>
                            {{ $carrier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Lokasi Asal</label>
                <select name="origin_location_id" required>
                    <option value="">Pilih Lokasi Asal</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}"
                            @selected(old('origin_location_id', $leg->origin_location_id ?? '') == $location->id)>
                            {{ $location->name }} - {{ $location->city }} - {{ $location->country }}
                        </option>
                    @endforeach
                </select>
                @error('origin_location_id')
                    <small style="color:#d9534f">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Lokasi Tujuan</label>
                <select name="destination_location_id" required>
                    <option value="">Pilih Lokasi Tujuan</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}"
                            @selected(old('destination_location_id', $leg->destination_location_id ?? '') == $location->id)>
                            {{ $location->name }} - {{ $location->city }} - {{ $location->country }}
                        </option>
                    @endforeach
                </select>
                @error('destination_location_id')
                    <small style="color:#d9534f">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Status Tahapan</label>
                <select name="status" required>
                    @foreach([
                        'pending' => 'Pending',
                        'in_transit' => 'In Transit',
                        'completed' => 'Completed',
                        'delayed' => 'Delayed',
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('status', $leg->status ?? 'pending') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <h4 class="journey-subtitle">Jadwal Perjalanan</h4>

        <div class="journey-form-grid">
            @if($isFirstLeg)
                <div class="form-group">
                    <label>Jadwal Keberangkatan Awal</label>
                    <input type="datetime-local"
                        name="scheduled_departure_at"
                        value="{{ old('scheduled_departure_at', $dateValue($leg->scheduled_departure_at ?? null)) }}">
                    <small>Operator mengisi jadwal awal ini.</small>
                    @error('scheduled_departure_at')
                        <small style="color:#d9534f">{{ $message }}</small>
                    @enderror
                </div>
            @else
                <div class="form-group">
                    <label>Jadwal Keberangkatan</label>
                    <input type="text" readonly
                        value="{{ $leg && $leg->scheduled_departure_at
                            ? \Illuminate\Support\Carbon::parse($leg->scheduled_departure_at)->format('d M Y, H:i')
                            : 'Dihitung otomatis setelah jadwal tahap sebelumnya tersedia' }}">
                    <small>Jadwal ini tidak diisi manual.</small>
                </div>
            @endif

            <div class="form-group">
                <label>Jadwal Kedatangan</label>
                <input type="text" readonly
                    value="{{ $leg && $leg->scheduled_arrival_at
                        ? \Illuminate\Support\Carbon::parse($leg->scheduled_arrival_at)->format('d M Y, H:i')
                        : 'Dihitung otomatis oleh sistem' }}">
                <small>Estimasi berdasarkan koordinat dan moda transportasi.</small>
            </div>

            <div class="form-group">
                <label>Aktual Keberangkatan</label>
                <input type="datetime-local"
                    name="actual_departure_at"
                    value="{{ old('actual_departure_at', $dateValue($leg->actual_departure_at ?? null)) }}">
                <small>Isi setelah keberangkatan benar-benar terjadi.</small>
                @error('actual_departure_at')
                    <small style="color:#d9534f">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Aktual Kedatangan</label>
                <input type="datetime-local"
                    name="actual_arrival_at"
                    value="{{ old('actual_arrival_at', $dateValue($leg->actual_arrival_at ?? null)) }}">
                <small>Isi setelah barang benar-benar tiba.</small>
                @error('actual_arrival_at')
                    <small style="color:#d9534f">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="map-info" style="margin-top:20px;">
            <strong>Informasi jadwal:</strong>
            Sistem menghitung estimasi kedatangan dan jadwal tahap berikutnya.
            Jadwal aktual tetap berdasarkan kejadian sebenarnya.
        </div>

        <div class="journey-form-actions">
            <button type="submit" class="journey-button">
                {{ $editing ? 'Simpan Perubahan' : 'Tambah Tahapan' }}
            </button>

            <a href="{{ route('shipments.journey.index', $shipment) }}"
                class="journey-cancel">
                Batal
            </a>
        </div>
    </form>
</div>
