
@extends('layouts.app')

@section('title', 'New Shipment')
@section('page-heading', 'Create New Shipment')

@push('styles')
<style>
    .create-shipment-page {
        max-width: 950px;
        margin: 0 auto;
        color: #3c5c72;
        font-family: 'Nunito', sans-serif;
    }

    .create-shipment-page .back {
        display: inline-block;
        color: #269ed9;
        text-decoration: none;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 22px;
    }

    .create-shipment-page .heading {
        margin-bottom: 25px;
    }

    .create-shipment-page .heading h1 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .create-shipment-page .heading p {
        color: #829db1;
        font-size: 13px;
        margin-top: 5px;
    }

    .create-shipment-page .form-panel {
        background: white;
        border: 1px solid #e5eff7;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(57,108,145,.055);
    }

    .create-shipment-page .form-section {
        margin-bottom: 28px;
    }

    .create-shipment-page .form-section h3 {
        color: #193d59;
        font-size: 15px;
        font-weight: 900;
        margin-bottom: 18px;
        padding-bottom: 11px;
        border-bottom: 1px solid #edf3f8;
    }

    .create-shipment-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .create-shipment-page .field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .create-shipment-page .field.full {
        grid-column: 1 / -1;
    }

    .create-shipment-page label {
        color: #58778f;
        font-size: 12px;
        font-weight: 900;
    }

    .create-shipment-page input,
    .create-shipment-page select,
    .create-shipment-page textarea {
        width: 100%;
        border: 1px solid #dceaf4;
        background: #fbfdff;
        border-radius: 11px;
        padding: 12px 14px;
        color: #3c5c72;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .create-shipment-page input:focus,
    .create-shipment-page select:focus,
    .create-shipment-page textarea:focus {
        border-color: #58bdeb;
        box-shadow: 0 0 0 3px rgba(88,189,235,.12);
    }

    .create-shipment-page textarea {
        min-height: 90px;
        resize: vertical;
    }

    .create-shipment-page .required {
        color: #e27d7d;
    }

    .create-shipment-page .error {
        color: #d65d68;
        font-size: 11px;
        font-weight: 700;
    }

    .create-shipment-page .alert {
        background: #ffe5e5;
        color: #bd5555;
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 12px;
        font-weight: 800;
    }

    .create-shipment-page .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #edf3f8;
        padding-top: 22px;
    }

    .create-shipment-page .btn {
        padding: 12px 22px;
        border-radius: 11px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 900;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .create-shipment-page .btn-cancel {
        background: #edf4f9;
        color: #64849c;
    }

    .create-shipment-page .btn-submit {
        background: #269ed9;
        color: white;
        box-shadow: 0 5px 15px rgba(38,158,217,.2);
    }

    .create-shipment-page .btn-submit:hover {
        background: #168bc5;
    }

    @media(max-width: 650px) {
        .create-shipment-page .form-panel {
            padding: 20px;
        }

        .create-shipment-page .form-grid {
            grid-template-columns: 1fr;
        }

        .create-shipment-page .field.full {
            grid-column: auto;
        }

        .create-shipment-page .form-actions {
            flex-direction: column-reverse;
        }

        .create-shipment-page .btn {
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="create-shipment-page">

    <a href="{{ route('shipments.index') }}" class="back">
        ← Back to Shipments
    </a>

    <div class="heading">
        <h1>Create New Shipment 📦</h1>
        <p>Masukkan informasi pengiriman baru untuk mulai memantau perjalanan barang anda!.</p>
    </div>

    <div class="form-panel">

        @if($errors->any())
            <div class="alert">
                <strong>Please check the following errors:</strong>
                <ul style="padding-left: 18px; margin-top: 7px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('shipments.store') }}" method="POST">
            @csrf

            <div class="form-section">
                <h3>👥 Shipment Parties</h3>

                <div class="form-grid">
                    <div class="field">
                        <label>Pengirim<span class="required">*</span></label>
                        <select name="sender_id" required>
                            <option value="">Pilih Pengirim</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected(old('sender_id') == $customer->id)>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sender_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Penerima<span class="required">*</span></label>
                        <select name="recipient_id" required>
                            <option value="">Pilih Penerima</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected(old('recipient_id') == $customer->id)>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('recipient_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>🌍 Route Information</h3>

                <div class="form-grid">
                    <div class="field">
                        <label>Lokasi Asal<span class="required">*</span></label>
                        <select name="origin_location_id" required>
                            <option value="">Pilih Lokasi Asal</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}"
                                    @selected(old('origin_location_id') == $location->id)>
                                    {{ $location->name }} - {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                        @error('origin_location_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Lokasi Tujuan<span class="required">*</span></label>
                        <select name="destination_location_id" required>
                            <option value="">Pilih Lokasi Tujuan</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}"
                                    @selected(old('destination_location_id') == $location->id)>
                                    {{ $location->name }} - {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                        @error('destination_location_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Ekspedisi</label>
                        <select name="carrier_id">
                            <option value="">Pilih Ekspedisi (optional)</option>
                            @foreach($carriers as $carrier)
                                <option value="{{ $carrier->id }}"
                                    @selected(old('carrier_id') == $carrier->id)>
                                    {{ $carrier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('carrier_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Mode Transportasi<span class="required">*</span></label>
                        <select name="transport_mode" required>
                            <option value="">Pilih Mode Transportasi</option>
                            <option value="sea" @selected(old('transport_mode') == 'sea')>Sea Freight</option>
                            <option value="air" @selected(old('transport_mode') == 'air')>Air Freight</option>
                            <option value="land" @selected(old('transport_mode') == 'land')>Land Transport</option>
                        </select>
                        @error('transport_mode')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Perkiraan Tiba</label>
                        <input
                            type="date"
                            name="estimated_delivery_at"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('estimated_delivery_at') }}"
                        >
                        @error('estimated_delivery_at')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>📦 Package Information</h3>

                <div class="form-grid">
                    <div class="field full">
                        <label>Deskripsi Barang</label>
                        <textarea
                            name="package_description"
                            placeholder="Jelaskan isi barang yang dikirim..."
                        >{{ old('package_description') }}</textarea>
                        @error('package_description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Berat (KG)</label>
                        <input
                            type="number"
                            name="weight"
                            min="0"
                            step="0.01"
                            value="{{ old('weight') }}"
                            placeholder="Example: 25.50"
                        >
                        @error('weight')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Nilai Barang</label>
                        <input
                            type="number"
                            name="declared_value"
                            min="0"
                            step="0.01"
                            value="{{ old('declared_value') }}"
                            placeholder="Example: 1500"
                        >
                        @error('declared_value')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Mata Uang<span class="required">*</span></label>
                        <select name="currency" required>
                            <option value="USD" @selected(old('currency', 'USD') == 'USD')>USD - US Dollar</option>
                            <option value="EUR" @selected(old('currency') == 'EUR')>EUR - Euro</option>
                            <option value="SGD" @selected(old('currency') == 'SGD')>SGD - Singapore Dollar</option>
                            <option value="IDR" @selected(old('currency') == 'IDR')>IDR - Indonesian Rupiah</option>
                            <option value="AUD" @selected(old('currency') == 'AUD')>AUD - Australian Dollar</option>
                        </select>
                        @error('currency')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('shipments.index') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    Save Shipment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
