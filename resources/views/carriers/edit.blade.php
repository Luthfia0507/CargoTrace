
@extends('layouts.app')

@section('title', 'Edit Ekspedisi')
@section('page-heading', 'Edit Ekspedisi')

@push('styles')
<style>
.carrier-form-page { max-width:850px; }
.carrier-panel { background:white; border:1px solid #e8eff5; border-radius:13px; padding:25px; }
.carrier-panel h2 { font-size:19px; margin:0 0 6px; color:#334155; }
.carrier-panel p { color:#8492a6; font-size:13px; margin:0 0 23px; }
.form-grid { display:grid; grid-template-columns:1fr 1fr; gap:19px; }
.form-group { display:flex; flex-direction:column; gap:8px; }
.form-group.full { grid-column:1 / -1; }
.form-group label { font-size:12px; font-weight:700; color:#536477; }
.form-group input,.form-group select { width:100%; box-sizing:border-box; padding:12px; border:1px solid #dfe8ef; border-radius:8px; outline:none; font-size:13px; background:white; }
.form-group input:focus,.form-group select:focus { border-color:#62b6e8; }
.error { color:#dc5967; font-size:11px; }
.form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:25px; }
.btn-save,.btn-cancel { padding:11px 17px; border-radius:8px; font-size:13px; font-weight:700; text-decoration:none; cursor:pointer; }
.btn-save { border:0; background:#62b6e8; color:white; }
.btn-cancel { background:#f1f5f9; color:#64748b; }
@media(max-width:600px) { .form-grid { grid-template-columns:1fr; } .form-group.full { grid-column:auto; } }
</style>
@endpush

@section('content')
<div class="carrier-form-page">
    <div class="carrier-panel">
        <h2>Informasi Ekspedisi</h2>
        <p>Perbarui informasi ekspedisi {{ $carrier->name }}.</p>

        <form action="{{ route('carriers.update', $carrier) }}" method="POST">
            @csrf
            @method('PUT')

            @include('carriers._form')

            <div class="form-actions">
                <a href="{{ route('carriers.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-save">Update Carriers</button>
            </div>
        </form>
    </div>
</div>
@endsection
