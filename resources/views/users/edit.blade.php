
@extends('layouts.app')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')

@section('content')

<style>
    .form-card {
        max-width: 720px;
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 18px;
        padding: 27px;
        box-shadow: 0 5px 18px rgba(52,116,153,.05);
    }

    .form-card h1 {
        color: #193d59;
        font-size: 23px;
        font-weight: 900;
        margin-bottom: 6px;
    }

    .form-description {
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

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dceaf3;
        border-radius: 10px;
        outline: none;
        background: #fbfdff;
        color: #3c5c72;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #58bdeb;
    }

    .field-error {
        display: block;
        color: #bd5555;
        margin-top: 5px;
        font-size: 11px;
    }

    .field-note {
        color: #829db1;
        font-size: 11px;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .save-btn,
    .cancel-btn {
        padding: 11px 18px;
        border: 0;
        border-radius: 10px;
        font-family: inherit;
        font-weight: 900;
        font-size: 12px;
        text-decoration: none;
        cursor: pointer;
    }

    .save-btn {
        background: #269ed9;
        color: white;
    }

    .cancel-btn {
        background: #edf5fa;
        color: #52758f;
    }

    .validation-box {
        background: #ffe5e5;
        color: #bd5555;
        padding: 13px 17px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 12px;
    }
</style>

<div class="form-card">
    <h1>Edit User Account</h1>
    <p class="form-description">Update account information for {{ $user->name }}.</p>

    @if($errors->any())
        <div class="validation-box">
            <strong>Please correct the following errors:</strong>
            <ul style="padding-left:18px; margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        @include('users._form')

        <div class="form-actions">
            <button type="submit" class="save-btn">Save Changes</button>
            <a href="{{ route('users.index') }}" class="cancel-btn">Cancel</a>
        </div>
    </form>
</div>

@endsection
