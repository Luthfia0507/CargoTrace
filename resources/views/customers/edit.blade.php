@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page-heading', 'Edit Customer')

@section('content')

<style>
    .form-card {
        max-width:750px;
        background:white;
        border:1px solid #e4eff7;
        border-radius:16px;
        padding:28px;
        margin-bottom:20px;
    }

    .form-card h1 {
        color:#193d59;
        font-size:23px;
        font-weight:900;
        margin-bottom:7px;
    }

    .form-card h2 {
        color:#193d59;
        font-size:18px;
        font-weight:900;
        margin-bottom:18px;
    }

    .form-card p {
        color:#829db1;
        font-size:13px;
        margin-bottom:25px;
    }

    .form-group { margin-bottom:18px; }

    .form-group label {
        display:block;
        color:#52758f;
        font-size:12px;
        font-weight:900;
        margin-bottom:8px;
    }

    .form-input {
        width:100%;
        padding:12px 14px;
        border:1px solid #dceaf4;
        border-radius:10px;
        outline:none;
        font-family:inherit;
        font-size:13px;
        color:#3c5c72;
    }

    .form-input:focus { border-color:#58bdeb; }

    .field-error {
        display:block;
        color:#cf6262;
        margin-top:5px;
    }

    .form-actions {
        display:flex;
        gap:10px;
        margin-top:25px;
    }

    .primary-btn, .secondary-btn, .reset-btn {
        padding:12px 18px;
        border-radius:10px;
        font-family:inherit;
        font-size:12px;
        font-weight:900;
        text-decoration:none;
        border:0;
        cursor:pointer;
        display:inline-block;
    }

    .primary-btn { background:#269ed9;color:white; }
    .secondary-btn { background:#eef5fa;color:#52758f; }
    .reset-btn { background:#fff0e5;color:#c87540; }

    .notice {
        padding:12px 15px;
        border-radius:10px;
        margin-bottom:15px;
        font-size:13px;
    }

    .success-notice { background:#e5f7ed;color:#32845d; }
    .error-notice { background:#fff0f0;color:#c65e5e; }

    .credential-box {
        padding:16px;
        border-radius:12px;
        background:#eaf7ff;
        border:1px solid #ccecff;
        margin-bottom:20px;
    }

    .credential-box strong {
        color:#168dc9;
        overflow-wrap:anywhere;
    }

    .credential-box p {
        margin:7px 0 0;
        font-size:12px;
    }

    .account-info {
        padding:15px;
        background:#f3f8ff;
        border-radius:10px;
        color:#52758f;
        font-size:13px;
        margin-bottom:18px;
    }
</style>

@if(session('success'))
    <div class="notice success-notice">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="notice error-notice">{{ session('error') }}</div>
@endif

@if(session('newCustomerPassword'))
    <div class="credential-box">
        <strong>🔐 Password Baru Berhasil Dibuat</strong>

        <p>
            Username:
            <strong>{{ $customer->user->username ?? '-' }}</strong>
        </p>

        <p>
            Password baru:
            <strong>{{ session('newCustomerPassword') }}</strong>
        </p>

        <p>
            Segera salin dan berikan password ini kepada Customer.
            Password hanya ditampilkan pada halaman ini setelah reset.
        </p>
    </div>
@endif

<div class="form-card">
    <h1>Edit Customer</h1>
    <p>Edit informasi pelanggan dan akun login yang terhubung.</p>

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')

        @include('customers._form')

        @if($customer->user)
            <div class="form-group">
                <label for="username">Username Login Customer</label>

                <input
                    class="form-input"
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', $customer->user->username) }}"
                    required
                >

                @error('username')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <small style="display:block;color:#829db1;margin-top:6px;">
                    Username ini digunakan Customer untuk login.
                </small>
            </div>
        @else
            <div class="account-info">
                Customer ini belum memiliki akun login. Akun dapat dibuat melalui menu User Admin.
            </div>
        @endif

        <div class="form-actions">
            <button type="submit" class="primary-btn">Update Customer</button>
            <a href="{{ route('customers.show', $customer) }}" class="secondary-btn">Kembali</a>
        </div>
    </form>
</div>

@if($customer->user)
    <div class="form-card">
        <h2>Reset Password Akun</h2>

        <p>
            Password lama tidak dapat dilihat. Gunakan tombol ini untuk membuat password baru.
        </p>

        <form
            action="{{ route('customers.reset-password', $customer) }}"
            method="POST"
            onsubmit="return confirm('Reset password akun Customer ini? Password lama tidak akan bisa digunakan lagi.')"
        >
            @csrf

            <button type="submit" class="reset-btn">
                Reset Password Customer
            </button>
        </form>
    </div>
@endif

@endsection