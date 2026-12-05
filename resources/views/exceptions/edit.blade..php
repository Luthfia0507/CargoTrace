
@extends('layouts.app')

@section('title', 'Edit Exception')
@section('page-heading', 'Edit Kendala Pengiriman')

@push('styles')
<style>
.exception-edit{max-width:850px;margin:auto;color:#58778f}
.exception-edit .panel{background:white;border:1px solid #e5eff7;border-radius:17px;padding:25px;box-shadow:0 8px 25px rgba(57,108,145,.045)}
.exception-edit h2{font-size:18px;color:#193d59;font-weight:900;margin-bottom:8px}
.exception-edit .sub{font-size:12px;color:#829db1;margin-bottom:22px}
.exception-edit .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.exception-edit .field{display:flex;flex-direction:column;gap:7px}
.exception-edit .full{grid-column:1/-1}
.exception-edit label{font-size:11px;font-weight:900;color:#58778f}
.exception-edit input,.exception-edit select,.exception-edit textarea{width:100%;box-sizing:border-box;border:1px solid #dceaf4;background:#fbfdff;border-radius:10px;padding:12px;font:12px 'Nunito',sans-serif;color:#3c5c72}
.exception-edit textarea{min-height:130px;resize:vertical}
.exception-edit .error{color:#bd5555;font-size:11px}
.exception-edit .actions{display:flex;gap:10px;margin-top:22px}
.exception-edit .btn{border:0;border-radius:9px;padding:11px 17px;background:#269ed9;color:white;font-size:11px;font-weight:900;text-decoration:none;cursor:pointer}
.exception-edit .cancel{background:#edf5fa;color:#58778f}
@media(max-width:600px){.exception-edit .grid{grid-template-columns:1fr}.exception-edit .full{grid-column:auto}}
</style>
@endpush

@section('content')
@php
    $typeLabels = [
        'customs_hold'=>'Tertahan di Bea Cukai',
        'weather_delay'=>'Keterlambatan Akibat Cuaca',
        'port_congestion'=>'Kepadatan Pelabuhan',
        'damaged'=>'Barang Rusak',
        'misrouted'=>'Salah Rute Pengiriman',
        'documentation_issue'=>'Masalah Dokumen',
    ];
@endphp

<div class="exception-edit">
    <div class="panel">
        <h2>Edit Exception</h2>
        <p class="sub">Tracking Number: {{ $exception->tracking_number }}</p>

        @if($errors->any())
            <div class="error" style="margin-bottom:15px">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('exceptions.update', $exception->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid">
                <div class="field">
                    <label for="type">Jenis Kendala</label>
                    <select name="type" id="type" required>
                        @foreach($typeLabels as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', strtolower($exception->type)) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="severity">Severity</label>
                    <select name="severity" id="severity" required>
                        @foreach(['low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi','critical'=>'Kritis'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('severity', strtolower($exception->severity)) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label for="status">Status</label>
                    <select name="status" id="status" required>
                        @foreach(['open'=>'Belum Ditangani','investigating'=>'Sedang Ditangani','resolved'=>'Selesai'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', strtolower($exception->status)) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label for="description">Deskripsi Kendala</label>
                    <textarea name="description" id="description" minlength="5" maxlength="2000" required>{{ old('description', $exception->description) }}</textarea>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('exceptions.show', $exception->id) }}" class="btn cancel">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
