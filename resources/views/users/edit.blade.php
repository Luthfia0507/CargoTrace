
@extends('layouts.app')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')

@section('content')

<style>
    .form-card{max-width:720px;background:white;border:1px solid #e4eff7;border-radius:18px;padding:27px;box-shadow:0 5px 18px rgba(52,116,153,.05)}
    .form-card h1{color:#193d59;font-size:23px;font-weight:900;margin-bottom:6px}
    .form-description{color:#829db1;font-size:13px;margin-bottom:25px}
    .form-group{margin-bottom:19px}
    .form-group label{display:block;color:#52758f;font-size:12px;font-weight:900;margin-bottom:8px}
    .form-group input,.form-group select{width:100%;padding:12px 13px;border:1px solid #dceaf3;border-radius:10px;outline:none;background:#fbfdff;color:#3c5c72;font-family:inherit}
    .form-group input:focus,.form-group select:focus{border-color:#58bdeb}
    .form-group input[readonly]{background:#f1f6fa;color:#829db1}
    .field-error{display:block;color:#bd5555;margin-top:5px;font-size:11px}
    .field-note{color:#829db1;font-size:11px;font-weight:600}
    .form-actions{display:flex;gap:10px;margin-top:25px}
    .save-btn,.cancel-btn{padding:11px 18px;border:0;border-radius:10px;font-family:inherit;font-weight:900;font-size:12px;text-decoration:none;cursor:pointer}
    .save-btn{background:#269ed9;color:white}
    .cancel-btn{background:#edf5fa;color:#52758f}
    .validation-box{background:#ffe5e5;color:#bd5555;padding:13px 17px;border-radius:10px;margin-bottom:18px;font-size:12px}
    .info-box{background:#eaf8ff;color:#39718f;border:1px solid #c8eafa;padding:14px 16px;border-radius:11px;font-size:12px;line-height:1.7;margin-bottom:20px}
</style>

<div class="form-card">
    <h1>Edit User Account</h1>
    <p class="form-description">
        Perbarui informasi akun {{ $user->name }}.
    </p>

    @if($errors->any())
        <div class="validation-box">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="padding-left:18px;margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        @if(strtolower($user->role?->name ?? '') === 'customer')
            <div class="info-box">
                Akun ini terhubung dengan data Customer.
                Mengubah username atau password tidak akan mengubah data kontak Customer.
            </div>

            <div class="form-group">
                <label>Nama Customer</label>
                <input type="text" value="{{ $user->customer?->name ?? $user->name }}" readonly>
            </div>

            <div class="form-group">
                <label for="username">Username Login</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', $user->username) }}"
                    required
                >
                @error('username')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Kosongkan jika tidak ingin mengganti password"
                    autocomplete="new-password"
                >
                <small class="field-note">Minimal 8 karakter jika ingin mengganti password.</small>
                @error('password')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    autocomplete="new-password"
                >
            </div>
        @else
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email Login</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="username">Username (Opsional)</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', $user->username) }}"
                >
                @error('username')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="role_id">User Role</label>
                <select
                    id="role_id"
                    name="role_id"
                    required
                    @if(auth()->id() === $user->id) disabled @endif
                >
                    @foreach($roles->where('name', '!=', 'customer') as $role)
                        <option
                            value="{{ $role->id }}"
                            @selected(old('role_id', $user->role_id) == $role->id)
                        >
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>

                @if(auth()->id() === $user->id)
                    <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                    <small class="field-note">Anda tidak dapat mengubah role akun sendiri.</small>
                @endif

                @error('role_id')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Kosongkan jika tidak ingin mengganti password"
                    autocomplete="new-password"
                >
                <small class="field-note">Minimal 8 karakter jika ingin mengganti password.</small>
                @error('password')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    autocomplete="new-password"
                >
            </div>
        @endif

        <div class="form-actions">
            <button type="submit" class="save-btn">Simpan Perubahan</button>
            <a href="{{ route('users.index') }}" class="cancel-btn">Batal</a>
        </div>
    </form>
</div>

@endsection
