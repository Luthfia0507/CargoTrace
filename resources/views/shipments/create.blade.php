
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Shipment | CargoTrace</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f3f8ff;
            color: #3c5c72;
            padding: 35px;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .back {
            display: inline-block;
            color: #269ed9;
            text-decoration: none;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 22px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            color: #193d59;
            font-size: 27px;
            font-weight: 900;
        }

        .heading p {
            color: #829db1;
            font-size: 13px;
            margin-top: 5px;
        }

        .form-panel {
            background: white;
            border: 1px solid #e5eff7;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(57,108,145,.055);
        }

        .form-section {
            margin-bottom: 28px;
        }

        .form-section h3 {
            color: #193d59;
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 18px;
            padding-bottom: 11px;
            border-bottom: 1px solid #edf3f8;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            color: #58778f;
            font-size: 12px;
            font-weight: 900;
        }

        input, select, textarea {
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

        input:focus, select:focus, textarea:focus {
            border-color: #58bdeb;
            box-shadow: 0 0 0 3px rgba(88,189,235,.12);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .required {
            color: #e27d7d;
        }

        .error {
            color: #d65d68;
            font-size: 11px;
            font-weight: 700;
        }

        .alert {
            background: #ffe5e5;
            color: #bd5555;
            padding: 13px 16px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 12px;
            font-weight: 800;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #edf3f8;
            padding-top: 22px;
        }

        .btn {
            padding: 12px 22px;
            border-radius: 11px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-cancel {
            background: #edf4f9;
            color: #64849c;
        }

        .btn-submit {
            background: #269ed9;
            color: white;
            box-shadow: 0 5px 15px rgba(38,158,217,.2);
        }

        .btn-submit:hover {
            background: #168bc5;
        }

        .helper {
            color: #829db1;
            font-size: 10px;
            margin-top: 2px;
        }

        @media(max-width: 650px) {
            body {
                padding: 18px;
            }

            .form-panel {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('shipments.index') }}" class="back">
        ← Back to Shipments
    </a>

    <div class="heading">
        <h1>Create New Shipment 📦</h1>
        <p>Register a new international shipment in CargoTrace.</p>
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
                        <label>Sender <span class="required">*</span></label>
                        <select name="sender_id" required>
                            <option value="">Select sender</option>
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
                        <label>Recipient <span class="required">*</span></label>
                        <select name="recipient_id" required>
                            <option value="">Select recipient</option>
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
                        <label>Origin Location <span class="required">*</span></label>
                        <select name="origin_location_id" required>
                            <option value="">Select origin</option>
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
                        <label>Destination Location <span class="required">*</span></label>
                        <select name="destination_location_id" required>
                            <option value="">Select destination</option>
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
                        <label>Carrier</label>
                        <select name="carrier_id">
                            <option value="">Select carrier (optional)</option>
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
                        <label>Transport Mode <span class="required">*</span></label>
                        <select name="transport_mode" required>
                            <option value="">Select transport mode</option>
                            <option value="sea" @selected(old('transport_mode') == 'sea')>Sea Freight</option>
                            <option value="air" @selected(old('transport_mode') == 'air')>Air Freight</option>
                            <option value="land" @selected(old('transport_mode') == 'land')>Land Transport</option>
                        </select>
                        @error('transport_mode')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Estimated Delivery</label>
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
                        <label>Package Description</label>
                        <textarea
                            name="package_description"
                            placeholder="Describe the shipment contents..."
                        >{{ old('package_description') }}</textarea>
                        @error('package_description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Weight (KG)</label>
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
                        <label>Declared Value</label>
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
                        <label>Currency <span class="required">*</span></label>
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
                    Save Shipment →
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
