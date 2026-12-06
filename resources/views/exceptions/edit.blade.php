
@extends('layouts.app')

@section('content')
<style>
    .exception-edit-page {
        max-width: 900px;
        margin: 0 auto;
        padding: 24px;
    }

    .exception-edit-card {
        background: #fff;
        border: 1px solid #e5edf5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 18px rgba(25, 61, 89, .06);
    }

    .exception-edit-page h2 {
        color: #193d59;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .exception-edit-page .subtitle {
        color: #718096;
        margin-bottom: 24px;
    }

    .exception-edit-page .form-label {
        display: block;
        color: #193d59;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .exception-edit-page .form-control,
    .exception-edit-page .form-select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d8e3ed;
        border-radius: 9px;
        background: #fff;
        color: #334155;
        margin-bottom: 18px;
    }

    .exception-edit-page .form-control:focus,
    .exception-edit-page .form-select:focus {
        outline: none;
        border-color: #58bdeb;
        box-shadow: 0 0 0 3px rgba(88, 189, 235, .15);
    }

    .exception-edit-page textarea {
        min-height: 130px;
        resize: vertical;
    }

    .exception-edit-page .shipment-info {
        padding: 13px 16px;
        background: #f0f8ff;
        border: 1px solid #dceffc;
        border-radius: 10px;
        margin-bottom: 24px;
        color: #193d59;
    }

    .exception-edit-page .error-text {
        display: block;
        color: #dc3545;
        font-size: 13px;
        margin-top: -12px;
        margin-bottom: 14px;
    }

    .exception-edit-page .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .exception-edit-page .btn-cancel,
    .exception-edit-page .btn-save {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .exception-edit-page .btn-cancel {
        background: #edf2f7;
        color: #475569;
    }

    .exception-edit-page .btn-save {
        background: #269ed9;
        color: white;
    }

    .exception-edit-page .btn-save:hover {
        background: #1689c2;
    }

    @media (max-width: 600px) {
        .exception-edit-page {
            padding: 14px;
        }

        .exception-edit-card {
            padding: 18px;
        }
    }
</style>

<div class="exception-edit-page">
    <div class="exception-edit-card">

        <h2>Edit Shipment Exception</h2>
        <p class="subtitle">
            Perbarui informasi exception pengiriman.
        </p>

        <div class="shipment-info">
            <strong>Tracking Number:</strong>
            {{ $exception->tracking_number }}
        </div>

        <form action="{{ route('exceptions.update', $exception->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <label class="form-label" for="type">
                Exception Type
            </label>

            <select name="type" id="type" class="form-select" required>
                <option value="customs_hold"
                    {{ old('type', $exception->type) == 'customs_hold' ? 'selected' : '' }}>
                    Customs Hold
                </option>
                <option value="weather_delay"
                    {{ old('type', $exception->type) == 'weather_delay' ? 'selected' : '' }}>
                    Weather Delay
                </option>
                <option value="port_congestion"
                    {{ old('type', $exception->type) == 'port_congestion' ? 'selected' : '' }}>
                    Port Congestion
                </option>
                <option value="damaged"
                    {{ old('type', $exception->type) == 'damaged' ? 'selected' : '' }}>
                    Damaged
                </option>
                <option value="misrouted"
                    {{ old('type', $exception->type) == 'misrouted' ? 'selected' : '' }}>
                    Misrouted
                </option>
                <option value="documentation_issue"
                    {{ old('type', $exception->type) == 'documentation_issue' ? 'selected' : '' }}>
                    Documentation Issue
                </option>
            </select>
            @error('type')
                <span class="error-text">{{ $message }}</span>
            @enderror

            <label class="form-label" for="severity">
                Severity
            </label>

            <select name="severity" id="severity" class="form-select" required>
                <option value="low"
                    {{ old('severity', $exception->severity) == 'low' ? 'selected' : '' }}>
                    Low
                </option>
                <option value="medium"
                    {{ old('severity', $exception->severity) == 'medium' ? 'selected' : '' }}>
                    Medium
                </option>
                <option value="high"
                    {{ old('severity', $exception->severity) == 'high' ? 'selected' : '' }}>
                    High
                </option>
                <option value="critical"
                    {{ old('severity', $exception->severity) == 'critical' ? 'selected' : '' }}>
                    Critical
                </option>
            </select>
            @error('severity')
                <span class="error-text">{{ $message }}</span>
            @enderror

            <label class="form-label" for="status">
                Status
            </label>

            <select name="status" id="status" class="form-select" required>
                <option value="open"
                    {{ old('status', $exception->status) == 'open' ? 'selected' : '' }}>
                    Open
                </option>
                <option value="investigating"
                    {{ old('status', $exception->status) == 'investigating' ? 'selected' : '' }}>
                    Investigating
                </option>
                <option value="resolved"
                    {{ old('status', $exception->status) == 'resolved' ? 'selected' : '' }}>
                    Resolved
                </option>
            </select>
            @error('status')
                <span class="error-text">{{ $message }}</span>
            @enderror

            <label class="form-label" for="description">
                Description
            </label>

            <textarea
                name="description"
                id="description"
                class="form-control"
                required
                minlength="5"
                maxlength="2000"
                placeholder="Describe the shipment exception..."
            >{{ old('description', $exception->description) }}</textarea>
            @error('description')
                <span class="error-text">{{ $message }}</span>
            @enderror

            <div class="actions">
                <a href="{{ route('exceptions.show', $exception->id) }}"
                   class="btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn-save">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
