
@extends('layouts.app')

@section('title', 'Tambah Lokasi')
@section('page-heading', 'Tambah Lokasi')

@section('content')

<style>
    .form-card {
        max-width: 750px;
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 17px;
        padding: 28px;
    }

    .form-card h1 {
        color: #193d59;
        font-size: 23px;
        font-weight: 900;
        margin-bottom: 7px;
    }

    .form-card p {
        color: #829db1;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        color: #52758f;
        font-size: 12px;
        font-weight: 900;
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dceaf4;
        border-radius: 10px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #3c5c72;
    }

    .form-input:focus {
        border-color: #58bdeb;
    }

    .field-error {
        display: block;
        color: #cf6262;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .primary-btn, .secondary-btn {
        padding: 12px 19px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 900;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .primary-btn {
        background: #269ed9;
        color: white;
    }

    .secondary-btn {
        background: #eef5fa;
        color: #52758f;
    }
</style>

<div class="form-card">

    <h1>Tambah Lokasi Baru</h1>
    <p>Masukkan informasi lokasi pada formulir berikut.</p>

    <form action="{{ route('locations.store') }}" method="POST">
        @csrf

        @include('locations._form')

        <div class="form-actions">
            <button type="submit" class="primary-btn">
                Simpan Lokasi
            </button>

            <a href="{{ route('locations.index') }}" class="secondary-btn">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
