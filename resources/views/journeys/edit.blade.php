
@extends('layouts.app')

@section('content')
<style>
    .journey-edit-page {
        max-width: 900px;
        color: #263b50;
    }

    .journey-edit-card {
        background: #fff;
        border: 1px solid #dceaf5;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(60, 120, 160, .05);
    }

    .journey-edit-page h2 {
        color: #244b70;
        margin-bottom: 6px;
    }

    .journey-edit-muted {
        color: #71869a;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .journey-edit-page .journey-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .journey-edit-page .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .journey-edit-page label {
        font-size: 13px;
        font-weight: 600;
        color: #48657d;
    }

    .journey-edit-page input,
    .journey-edit-page select {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #d4e3ef;
        border-radius: 8px;
        background: #fbfdff;
        color: #304b62;
    }

    .journey-edit-page input:focus,
    .journey-edit-page select:focus {
        outline: none;
        border-color: #76b8e8;
        box-shadow: 0 0 0 3px rgba(118, 184, 232, .15);
    }

    .journey-edit-page .journey-subtitle {
        margin: 22px 0 14px;
        color: #456984;
    }

    .journey-edit-page .journey-form-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 20px;
    }

    .journey-edit-page .journey-button {
        border: 0;
        border-radius: 8px;
        padding: 11px 17px;
        background: #64afe0;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .journey-edit-page .journey-cancel {
        color: #61798d;
        text-decoration: none;
        font-size: 14px;
    }

    .journey-edit-page .error-text {
        color: #d45e5e;
        font-size: 12px;
    }

    @media (max-width: 700px) {
        .journey-edit-page .journey-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="journey-edit-page">
    <h2>Edit Tahapan Perjalanan</h2>

    <div class="journey-edit-muted">
        Shipment: {{ $shipment->tracking_number }}
        · Tahapan {{ $leg->sequence }}
    </div>

    <div class="journey-edit-card">
        @if($errors->any())
            <div style="padding:12px;background:#fff0ed;color:#b94e43;border-radius:8px;margin-bottom:18px;">
                Periksa kembali data yang dimasukkan.
            </div>
        @endif

        @include('journeys._form', [
            'action' => route('shipments.journey.update', [$shipment, $leg->id]),
            'editing' => true,
            'leg' => $leg,
            'shipment' => $shipment,
            'locations' => $locations,
            'carriers' => $carriers
        ])
    </div>
</div>
@endsection
