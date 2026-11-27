
@php
    $editing = $editing ?? false;
    $leg = $leg ?? null;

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

    $selectedMode = old(
        'transport_mode',
        $leg->transport_mode ?? 'land'
    );
@endphp

<form action="{{ $action }}" method="POST">
    @csrf

    @if($editing)
        @method('PUT')
    @endif

    <div class="journey-form-grid">

        {{-- Urutan Tahapan --}}
        <div class="form-group">
            <label>Urutan Tahapan</label>
            <input
                type="number"
                name="sequence"
                min="1"
                required
                value="{{ old('sequence', $leg->sequence ?? ($nextSequence ?? 1)) }}"
                placeholder="Contoh: 1"
            >
            @error('sequence')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        {{-- Moda Transportasi --}}
        <div class="form-group">
            <label>Moda Transportasi</label>
            <select name="transport_mode" required>
                <option value="">Pilih moda transportasi</option>

                @foreach($transportModes as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected($selectedMode == $value)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('transport_mode')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        {{-- Carrier --}}
        <div class="form-group">
            <label>Carrier</label>
            <select name="carrier_id">
                <option value="">Pilih Carrier (opsional)</option>

                @foreach($carriers as $carrier)
                    <option
                        value="{{ $carrier->id }}"
                        @selected(old('carrier_id', $leg->carrier_id ?? '') == $carrier->id)
                    >
                        {{ $carrier->name }}
                    </option>
                @endforeach
            </select>

            @error('carrier_id')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        {{-- Lokasi Asal --}}
        <div class="form-group">
            <label>Lokasi Asal</label>
            <select name="origin_location_id" required>
                <option value="">Pilih lokasi asal</option>

                @foreach($locations as $location)
                    <option
                        value="{{ $location->id }}"
                        @selected(old('origin_location_id', $leg->origin_location_id ?? '') == $location->id)
                    >
                        {{ $location->name }}
                        @if($location->city)
                            - {{ $location->city }}
                        @endif
                        ({{ $location->country }})
                    </option>
                @endforeach
            </select>

            @error('origin_location_id')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        {{-- Lokasi Tujuan --}}
        <div class="form-group">
            <label>Lokasi Tujuan</label>
            <select name="destination_location_id" required>
                <option value="">Pilih lokasi tujuan</option>

                @foreach($locations as $location)
                    <option
                        value="{{ $location->id }}"
                        @selected(old('destination_location_id', $leg->destination_location_id ?? '') == $location->id)
                    >
                        {{ $location->name }}
                        @if($location->city)
                            - {{ $location->city }}
                        @endif
                        ({{ $location->country }})
                    </option>
                @endforeach
            </select>

            @error('destination_location_id')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label>Status Perjalanan</label>
            <select name="status" required>
                @foreach([
                    'pending' => 'Pending',
                    'in_transit' => 'In Transit',
                    'completed' => 'Completed',
                    'delayed' => 'Delayed',
                ] as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(old('status', $leg->status ?? 'pending') == $value)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

    </div>

    <h4 class="journey-subtitle">
        Jadwal Keberangkatan dan Kedatangan
    </h4>

    <div class="journey-form-grid">

        <div class="form-group">
            <label>Jadwal Keberangkatan</label>
            <input
                type="datetime-local"
                name="scheduled_departure_at"
                value="{{ old('scheduled_departure_at', $dateValue($leg->scheduled_departure_at ?? null)) }}"
            >
            @error('scheduled_departure_at')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Keberangkatan Aktual</label>
            <input
                type="datetime-local"
                name="actual_departure_at"
                value="{{ old('actual_departure_at', $dateValue($leg->actual_departure_at ?? null)) }}"
            >
            @error('actual_departure_at')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Jadwal Kedatangan</label>
            <input
                type="datetime-local"
                name="scheduled_arrival_at"
                value="{{ old('scheduled_arrival_at', $dateValue($leg->scheduled_arrival_at ?? null)) }}"
            >
            @error('scheduled_arrival_at')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Kedatangan Aktual</label>
            <input
                type="datetime-local"
                name="actual_arrival_at"
                value="{{ old('actual_arrival_at', $dateValue($leg->actual_arrival_at ?? null)) }}"
            >
            @error('actual_arrival_at')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

    </div>

    <div class="journey-form-actions">
        <button type="submit" class="journey-button">
            {{ $editing ? 'Simpan Perubahan' : 'Tambah Tahapan' }}
        </button>

        <a
            href="{{ route('shipments.journey.index', $shipment) }}"
            class="journey-cancel"
        >
            Batal
        </a>
    </div>
</form>
