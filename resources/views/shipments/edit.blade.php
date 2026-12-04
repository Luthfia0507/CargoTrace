
@extends('layouts.app')

@section('title', 'Edit Shipment')
@section('page-heading', 'Edit Shipment')

@push('styles')
<style>
.edit-shipment {
    max-width: 950px;
    margin: 0 auto;
    color: #3c5c72;
    font-family: 'Nunito', sans-serif;
}
.edit-shipment .back {
    display: inline-block;
    color: #269ed9;
    text-decoration: none;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 22px;
}
.edit-shipment .heading {
    margin-bottom: 25px;
}
.edit-shipment h1 {
    color: #193d59;
    font-size: 27px;
    font-weight: 900;
}
.edit-shipment .heading p {
    color: #829db1;
    font-size: 13px;
    margin-top: 5px;
}
.edit-shipment .panel {
    background: white;
    border: 1px solid #e5eff7;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 25px rgba(57,108,145,.055);
}
.edit-shipment .section {
    margin-bottom: 28px;
}
.edit-shipment h3 {
    color: #193d59;
    font-size: 15px;
    font-weight: 900;
    margin-bottom: 18px;
    padding-bottom: 11px;
    border-bottom: 1px solid #edf3f8;
}
.edit-shipment .grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}
.edit-shipment .field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}
.edit-shipment .full {
    grid-column: 1 / -1;
}
.edit-shipment label {
    color: #58778f;
    font-size: 12px;
    font-weight: 900;
}
.edit-shipment input,
.edit-shipment select,
.edit-shipment textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #dceaf4;
    background: #fbfdff;
    border-radius: 11px;
    padding: 12px 14px;
    color: #3c5c72;
    font-family: inherit;
    font-size: 12px;
}
.edit-shipment textarea {
    min-height: 85px;
}
.edit-shipment .required {
    color: #e27d7d;
}
.edit-shipment .error {
    color: #d65d68;
    font-size: 11px;
    font-weight: 700;
}
.edit-shipment .alert {
    background: #ffe5e5;
    color: #bd5555;
    padding: 13px 16px;
    border-radius: 11px;
    margin-bottom: 20px;
    font-size: 12px;
}
.edit-shipment .item-card {
    border: 1px solid #e1edf6;
    background: #fbfdff;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 15px;
}
.edit-shipment .item-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 17px;
}
.edit-shipment .item-head strong {
    color: #269ed9;
    font-size: 13px;
}
.edit-shipment .unit-input {
    display: grid;
    grid-template-columns: 1fr 105px;
    gap: 8px;
}
.edit-shipment .note {
    color: #829db1;
    font-size: 10px;
}
.edit-shipment .add-item {
    border: 1px dashed #58bdeb;
    color: #269ed9;
    background: #f2faff;
    padding: 11px 16px;
    border-radius: 10px;
    font-weight: 900;
    cursor: pointer;
}
.edit-shipment .remove-item {
    border: none;
    background: #fff0f0;
    color: #d65d68;
    padding: 7px 11px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 900;
    cursor: pointer;
}
.edit-shipment .actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    border-top: 1px solid #edf3f8;
    padding-top: 22px;
}
.edit-shipment .btn {
    padding: 12px 22px;
    border-radius: 11px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 900;
    text-decoration: none;
    cursor: pointer;
    border: none;
}
.edit-shipment .cancel {
    background: #edf4f9;
    color: #64849c;
}
.edit-shipment .submit {
    background: #269ed9;
    color: white;
}
@media(max-width:650px) {
    .edit-shipment .panel { padding: 20px; }
    .edit-shipment .grid { grid-template-columns: 1fr; }
    .edit-shipment .full { grid-column: auto; }
    .edit-shipment .actions { flex-direction: column-reverse; }
    .edit-shipment .btn { text-align: center; }
}
</style>
@endpush

@section('content')
<div class="edit-shipment">
    <a href="{{ route('shipments.show', $shipment) }}" class="back">
        ← Kembali ke Detail Shipment
    </a>

    <div class="heading">
        <h1>Edit Shipment 📦</h1>
        <p>Perbarui informasi pengiriman tanpa mengubah nomor resi dan riwayat perjalanan.</p>
    </div>

    <div class="panel">
        <div class="section">
            <h3>Tracking Number</h3>
            <strong>{{ $shipment->tracking_number }}</strong>
            <p class="note">Nomor resi tidak dapat diubah.</p>
            <p class="note">Status saat ini: {{ $shipment->status }}</p>
        </div>

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="edit-shipment-form"
              action="{{ route('shipments.update', $shipment) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="section">
                <h3>👥 Informasi Pengirim dan Penerima</h3>
                <div class="grid">
                    <div class="field">
                        <label>Pengirim *</label>
                        <select name="sender_id" required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected(old('sender_id', $shipment->sender_id) == $customer->id)>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sender_id')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label>Penerima *</label>
                        <select name="recipient_id" required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected(old('recipient_id', $shipment->recipient_id) == $customer->id)>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('recipient_id')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>🌍 Informasi Rute</h3>
                <div class="grid">
                    <div class="field">
                        <label>Lokasi Asal *</label>
                        <select name="origin_location_id" required>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}"
                                    @selected(old('origin_location_id', $shipment->origin_location_id) == $location->id)>
                                    {{ $location->name }} - {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                        @error('origin_location_id')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label>Lokasi Tujuan *</label>
                        <select name="destination_location_id" required>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}"
                                    @selected(old('destination_location_id', $shipment->destination_location_id) == $location->id)>
                                    {{ $location->name }} - {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                        @error('destination_location_id')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label>Ekspedisi</label>
                        <select name="carrier_id">
                            <option value="">Tanpa Ekspedisi</option>
                            @foreach($carriers as $carrier)
                                <option value="{{ $carrier->id }}"
                                    @selected(old('carrier_id', $shipment->carrier_id) == $carrier->id)>
                                    {{ $carrier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('carrier_id')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label>Mode Transportasi *</label>
                        <select name="transport_mode" required>
                            <option value="sea" @selected(old('transport_mode', $shipment->transport_mode) == 'sea')>Sea Freight</option>
                            <option value="air" @selected(old('transport_mode', $shipment->transport_mode) == 'air')>Air Freight</option>
                            <option value="land" @selected(old('transport_mode', $shipment->transport_mode) == 'land')>Land Transport</option>
                        </select>
                        @error('transport_mode')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label>Perkiraan Tiba</label>
                        <input type="date"
                               name="estimated_delivery_at"
                               value="{{ old('estimated_delivery_at', $shipment->estimated_delivery_at?->format('Y-m-d')) }}">
                        @error('estimated_delivery_at')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>📦 Informasi Barang</h3>
                <div id="items-container">
                    @php
                        $oldItems = old('items');
                        if (!is_array($oldItems)) {
                            $oldItems = $shipment->items->map(fn($item) => [
                                'id' => $item->id,
                                'item_name' => $item->item_name,
                                'cargo_type' => $item->cargo_type,
                                'description' => $item->description,
                                'quantity' => $item->quantity,
                                'weight' => $item->weight,
                                'volume' => $item->volume,
                            ])->toArray();
                        }
                    @endphp

                    @foreach($oldItems as $index => $item)
                        <div class="item-card">
                            <input type="hidden"
                                   name="items[{{ $index }}][id]"
                                   value="{{ $item['id'] ?? '' }}">

                            <div class="item-head">
                                <strong class="item-title">Item {{ $index + 1 }}</strong>
                                <button type="button" class="remove-item">Hapus</button>
                            </div>

                            <div class="grid">
                                <div class="field">
                                    <label>Nama Barang *</label>
                                    <input type="text"
                                           name="items[{{ $index }}][item_name]"
                                           value="{{ $item['item_name'] ?? '' }}"
                                           required>
                                </div>

                                <div class="field">
                                    <label>Jenis Muatan</label>
                                    <input type="text"
                                           name="items[{{ $index }}][cargo_type]"
                                           value="{{ $item['cargo_type'] ?? '' }}">
                                </div>

                                <div class="field full">
                                    <label>Deskripsi Barang</label>
                                    <textarea name="items[{{ $index }}][description]">{{ $item['description'] ?? '' }}</textarea>
                                </div>

                                <div class="field">
                                    <label>Jumlah *</label>
                                    <input type="number"
                                           name="items[{{ $index }}][quantity]"
                                           min="1"
                                           value="{{ $item['quantity'] ?? 1 }}"
                                           required>
                                </div>

                                <div class="field">
                                    <label>Berat per Unit (KG)</label>
                                    <input type="number"
                                           name="items[{{ $index }}][weight]"
                                           min="0"
                                           step="any"
                                           value="{{ $item['weight'] ?? '' }}">
                                </div>

                                <div class="field">
                                    <label>Volume per Unit (m³)</label>
                                    <input type="number"
                                           name="items[{{ $index }}][volume]"
                                           min="0"
                                           step="any"
                                           value="{{ $item['volume'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="add-item" id="add-item">
                    + Tambah Barang
                </button>
                @error('items')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="section">
                <h3>💰 Nilai Pengiriman</h3>
                <div class="grid">
                    <div class="field">
                        <label>Deskripsi Paket</label>
                        <textarea name="package_description">{{ old('package_description', $shipment->package_description) }}</textarea>
                    </div>

                    <div class="field">
                        <label>Nilai Barang</label>
                        <input type="number"
                               name="declared_value"
                               min="0"
                               step="0.01"
                               value="{{ old('declared_value', $shipment->declared_value) }}">
                    </div>

                    <div class="field">
                        <label>Mata Uang *</label>
                        <select name="currency" required>
                            @foreach(['USD', 'EUR', 'SGD', 'IDR', 'AUD'] as $currency)
                                <option value="{{ $currency }}"
                                    @selected(old('currency', $shipment->currency) == $currency)>
                                    {{ $currency }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('shipments.show', $shipment) }}"
                   class="btn cancel">Batal</a>

                <button type="submit" class="btn submit">
                    Simpan Perubahan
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

    let itemIndex = container.querySelectorAll('.item-card').length;

    function updateTitles() {
        const cards = container.querySelectorAll('.item-card');

        cards.forEach((card, index) => {
            card.querySelector('.item-title').textContent = 'Item ' + (index + 1);
            const removeButton = card.querySelector('.remove-item');

            if (removeButton) {
                removeButton.style.display =
                    cards.length > 1 ? 'inline-block' : 'none';
            }
        });
    }

    addButton.addEventListener('click', function () {
        const card = document.createElement('div');
        card.className = 'item-card';

        card.innerHTML = `
            <input type="hidden" name="items[${itemIndex}][id]" value="">

            <div class="item-head">
                <strong class="item-title"></strong>
                <button type="button" class="remove-item">Hapus</button>
            </div>

            <div class="grid">
                <div class="field">
                    <label>Nama Barang *</label>
                    <input type="text"
                           name="items[${itemIndex}][item_name]"
                           required>
                </div>

                <div class="field">
                    <label>Jenis Muatan</label>
                    <input type="text"
                           name="items[${itemIndex}][cargo_type]">
                </div>

                <div class="field full">
                    <label>Deskripsi Barang</label>
                    <textarea name="items[${itemIndex}][description]"></textarea>
                </div>

                <div class="field">
                    <label>Jumlah *</label>
                    <input type="number"
                           name="items[${itemIndex}][quantity]"
                           min="1"
                           value="1"
                           required>
                </div>

                <div class="field">
                    <label>Berat per Unit (KG)</label>
                    <input type="number"
                           name="items[${itemIndex}][weight]"
                           min="0"
                           step="any">
                </div>

                <div class="field">
                    <label>Volume per Unit (m³)</label>
                    <input type="number"
                           name="items[${itemIndex}][volume]"
                           min="0"
                           step="any">
                </div>
            </div>
        `;

        container.appendChild(card);
        itemIndex++;
        updateTitles();
    });

    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-item')) {
            event.target.closest('.item-card').remove();
            updateTitles();
        }
    });

    updateTitles();
});
</script>
@endpush
