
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
        min-width: 0;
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
        box-sizing: border-box;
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

    .create-shipment-page .item-card {
        border: 1px solid #e1edf6;
        background: #fbfdff;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 15px;
    }

    .create-shipment-page .item-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 17px;
    }

    .create-shipment-page .item-card-header strong {
        color: #269ed9;
        font-size: 13px;
    }

    .create-shipment-page .btn-add-item {
        border: 1px dashed #58bdeb;
        color: #269ed9;
        background: #f2faff;
        padding: 11px 16px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 900;
        cursor: pointer;
        margin-top: 3px;
    }

    .create-shipment-page .btn-remove-item {
        border: none;
        background: #fff0f0;
        color: #d65d68;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
    }

    .create-shipment-page .unit-input {
        display: grid;
        grid-template-columns: 1fr 105px;
        gap: 8px;
    }

    .create-shipment-page .unit-input input,
    .create-shipment-page .unit-input select {
        min-width: 0;
    }

    .create-shipment-page .field-note {
        color: #829db1;
        font-size: 10px;
        line-height: 1.5;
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
        <p>Masukkan informasi pengiriman baru untuk mulai memantau perjalanan barang anda.</p>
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

        <form id="shipment-form" action="{{ route('shipments.store') }}" method="POST">
            @csrf

            {{-- SHIPMENT PARTIES --}}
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

            {{-- ROUTE INFORMATION --}}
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

            {{-- PACKAGE ITEMS --}}
            <div class="form-section">
                <h3>📦 Package Information</h3>

                <div id="items-container">
                    @php
                        $oldItems = old('items', [
                            [
                                'item_name' => '',
                                'cargo_type' => '',
                                'description' => '',
                                'quantity' => 1,
                                'weight' => '',
                                'weight_unit' => 'kg',
                                'volume' => '',
                            ]
                        ]);
                    @endphp

                    @foreach($oldItems as $index => $item)
                        <div class="item-card">
                            <div class="item-card-header">
                                <strong class="item-title">Item {{ $index + 1 }}</strong>

                                @if($index > 0)
                                    <button type="button" class="btn-remove-item">Remove</button>
                                @endif
                            </div>

                            <div class="form-grid">
                                <div class="field">
                                    <label>Nama Barang<span class="required">*</span></label>
                                    <input
                                        type="text"
                                        name="items[{{ $index }}][item_name]"
                                        value="{{ $item['item_name'] ?? '' }}"
                                        placeholder="Contoh: Electronic Equipment"
                                        required
                                    >
                                    @error("items.$index.item_name")
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label>Jenis Muatan</label>
                                    <input
                                        type="text"
                                        name="items[{{ $index }}][cargo_type]"
                                        value="{{ $item['cargo_type'] ?? '' }}"
                                        placeholder="Contoh: Electronics"
                                    >
                                    @error("items.$index.cargo_type")
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="field full">
                                    <label>Deskripsi Barang</label>
                                    <textarea
                                        name="items[{{ $index }}][description]"
                                        placeholder="Keterangan tambahan barang..."
                                    >{{ $item['description'] ?? '' }}</textarea>
                                    @error("items.$index.description")
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label>Jumlah<span class="required">*</span></label>
                                    <input
                                        type="number"
                                        name="items[{{ $index }}][quantity]"
                                        min="1"
                                        step="1"
                                        value="{{ $item['quantity'] ?? 1 }}"
                                        required
                                    >
                                    @error("items.$index.quantity")
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label>Berat per Unit</label>
                                    <div class="unit-input">
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][weight]"
                                            class="weight-input"
                                            min="0"
                                            step="any"
                                            value="{{ $item['weight'] ?? '' }}"
                                            placeholder="Contoh: 250"
                                        >

                                        <select class="weight-unit">
                                            <option value="kg" @selected(($item['weight_unit'] ?? 'kg') == 'kg')>KG</option>
                                            <option value="g" @selected(($item['weight_unit'] ?? 'kg') == 'g')>Gram</option>
                                        </select>
                                    </div>
                                    <span class="field-note">Berat satu unit barang. Sistem menghitung total berdasarkan jumlah.</span>
                                    @error("items.$index.weight")
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label>Volume per Unit (m³)</label>
                                    <input
                                        type="number"
                                        name="items[{{ $index }}][volume]"
                                        min="0"
                                        step="any"
                                        value="{{ $item['volume'] ?? '' }}"
                                        placeholder="Contoh: 0.025"
                                    >
                                    <span class="field-note">Volume satu unit barang. Sistem menghitung total berdasarkan jumlah.</span>
                                    @error("items.$index.volume")
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn-add-item" id="add-item">
                    + Add Another Item
                </button>

                @error('items')
                    <div class="error" style="margin-top: 10px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- DECLARED VALUE --}}
            <div class="form-section">
                <h3>💰 Shipment Value</h3>

                <div class="form-grid">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('items-container');
    const addButton = document.getElementById('add-item');
    const form = document.getElementById('shipment-form');

    let itemIndex = {{ count($oldItems) }};

    function updateItemTitles() {
        const cards = container.querySelectorAll('.item-card');

        cards.forEach((card, index) => {
            card.querySelector('.item-title').textContent = 'Item ' + (index + 1);

            const removeButton = card.querySelector('.btn-remove-item');

            if (removeButton) {
                removeButton.style.display = cards.length > 1 ? 'inline-block' : 'none';
            }
        });
    }

    addButton.addEventListener('click', function () {
        const card = document.createElement('div');
        card.className = 'item-card';

        card.innerHTML = `
            <div class="item-card-header">
                <strong class="item-title"></strong>
                <button type="button" class="btn-remove-item">Remove</button>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Nama Barang<span class="required">*</span></label>
                    <input type="text"
                        name="items[${itemIndex}][item_name]"
                        placeholder="Contoh: Electronic Equipment"
                        required>
                </div>

                <div class="field">
                    <label>Jenis Muatan</label>
                    <input type="text"
                        name="items[${itemIndex}][cargo_type]"
                        placeholder="Contoh: Electronics">
                </div>

                <div class="field full">
                    <label>Deskripsi Barang</label>
                    <textarea
                        name="items[${itemIndex}][description]"
                        placeholder="Keterangan tambahan barang..."></textarea>
                </div>

                <div class="field">
                    <label>Jumlah<span class="required">*</span></label>
                    <input type="number"
                        name="items[${itemIndex}][quantity]"
                        min="1"
                        step="1"
                        value="1"
                        required>
                </div>

                <div class="field">
                    <label>Berat per Unit</label>
                    <div class="unit-input">
                        <input type="number"
                            name="items[${itemIndex}][weight]"
                            class="weight-input"
                            min="0"
                            step="any"
                            placeholder="Contoh: 250">

                        <select class="weight-unit">
                            <option value="kg">KG</option>
                            <option value="g">Gram</option>
                        </select>
                    </div>
                    <span class="field-note">Berat satu unit barang. Sistem menghitung total berdasarkan jumlah.</span>
                </div>

                <div class="field">
                    <label>Volume per Unit (m³)</label>
                    <input type="number"
                        name="items[${itemIndex}][volume]"
                        min="0"
                        step="any"
                        placeholder="Contoh: 0.025">
                    <span class="field-note">Volume satu unit barang. Sistem menghitung total berdasarkan jumlah.</span>
                </div>
            </div>
        `;

        container.appendChild(card);
        itemIndex++;
        updateItemTitles();
    });

    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('btn-remove-item')) {
            event.target.closest('.item-card').remove();
            updateItemTitles();
        }
    });

    form.addEventListener('submit', function () {
        container.querySelectorAll('.item-card').forEach(function (card) {
            const weightInput = card.querySelector('.weight-input');
            const weightUnit = card.querySelector('.weight-unit');

            if (!weightInput || !weightUnit || weightInput.value.trim() === '') {
                return;
            }

            let weight = Number(weightInput.value);

            if (weightUnit.value === 'g') {
                weight = weight / 1000;
            }

            // Kirim semua berat ke controller dalam satuan KG.
            weightInput.value = weight.toFixed(4);
        });
    });

    updateItemTitles();
});
</script>
@endpush
