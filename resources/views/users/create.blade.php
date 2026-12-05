
@extends('layouts.app')

@section('title', 'Add User')
@section('page-heading', 'Add User')

@section('content')

<style>
    .form-card{max-width:720px;background:white;border:1px solid #e4eff7;border-radius:18px;padding:27px;box-shadow:0 5px 18px rgba(52,116,153,.05)}
    .form-card h1{color:#193d59;font-size:23px;font-weight:900;margin-bottom:6px}
    .form-description{color:#829db1;font-size:13px;margin-bottom:25px}
    .form-group{margin-bottom:19px}
    .form-group label{display:block;color:#52758f;font-size:12px;font-weight:900;margin-bottom:8px}
    .form-group input,.form-group select{width:100%;padding:12px 13px;border:1px solid #dceaf3;border-radius:10px;outline:none;background:#fbfdff;color:#3c5c72;font-family:inherit}
    .form-group input:focus,.form-group select:focus{border-color:#58bdeb}
    .field-error{display:block;color:#bd5555;margin-top:5px;font-size:11px}
    .form-actions{display:flex;gap:10px;margin-top:25px}
    .save-btn,.cancel-btn{padding:11px 18px;border:0;border-radius:10px;font-family:inherit;font-weight:900;font-size:12px;text-decoration:none;cursor:pointer}
    .save-btn{background:#269ed9;color:white}
    .cancel-btn{background:#edf5fa;color:#52758f}
    .validation-box{background:#ffe5e5;color:#bd5555;padding:13px 17px;border-radius:10px;margin-bottom:18px;font-size:12px}
    .info-box{background:#eaf8ff;color:#39718f;border:1px solid #c8eafa;padding:14px 16px;border-radius:11px;font-size:12px;line-height:1.7;margin-bottom:20px}
    .hidden{display:none}
</style>

<div class="form-card">
    <h1>Tambah User</h1>
    <p class="form-description">Buat akun Administrator, Operator, atau Customer.</p>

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

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="role_id">Jenis Akun</label>
            <select id="role_id" name="role_id" required>
                <option value="">Pilih jenis akun</option>
                @foreach($roles as $role)
                    <option
                        value="{{ $role->id }}"
                        data-role="{{ strtolower($role->name) }}"
                        @selected(old('role_id') == $role->id)
                    >
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            @error('role_id')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div id="customerFields" class="hidden">
            <div class="info-box">
                Username dan password akan dibuat otomatis oleh sistem.
                Pilih Customer yang sudah terdaftar dan belum memiliki akun login.
                Kredensial akan ditampilkan setelah akun berhasil dibuat.
            </div>

            <div class="form-group">
                <label for="customer_id">Pilih Data Customer</label>
                <select id="customer_id" name="customer_id">
                    <option value="">Pilih Customer</option>
                    @foreach($customers as $customer)
                        <option
                            value="{{ $customer->id }}"
                            @selected(old('customer_id') == $customer->id)
                        >
                            {{ $customer->name }}
                            @if($customer->company)
                                — {{ $customer->company }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('customer_id')<small class="field-error">{{ $message }}</small>@enderror

                @if($customers->isEmpty())
                    <small class="field-error">
                        Semua Customer sudah memiliki akun atau belum ada data Customer.
                    </small>
                @endif
            </div>
        </div>

        <div id="normalFields">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                >
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email Login</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                >
                @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="username">Username (Opsional)</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username jika diperlukan"
                >
                @error('username')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                >
                @error('password')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="save-btn" id="submitButton">Buat Akun</button>
            <a href="{{ route('users.index') }}" class="cancel-btn">Batal</a>
        </div>
    </form>
</div>

<script>
    const roleSelect = document.getElementById('role_id');
    const customerFields = document.getElementById('customerFields');
    const normalFields = document.getElementById('normalFields');
    const customerSelect = document.getElementById('customer_id');
    const submitButton = document.getElementById('submitButton');

    const normalInputs = normalFields.querySelectorAll('input');
    const normalRequired = ['name', 'email', 'password', 'password_confirmation'];

    function updateAccountForm() {
        const selectedOption = roleSelect.options[roleSelect.selectedIndex];
        const selectedRole = selectedOption
            ? selectedOption.dataset.role
            : '';

        const isCustomer = selectedRole === 'customer';

        customerFields.classList.toggle('hidden', !isCustomer);
        normalFields.classList.toggle('hidden', isCustomer);

        customerSelect.required = isCustomer;

        normalInputs.forEach(input => {
            input.disabled = isCustomer;
            input.required = !isCustomer && normalRequired.includes(input.name);
        });

        submitButton.textContent = isCustomer
            ? 'Buat Akun Customer Otomatis'
            : 'Buat Akun';
    }

    roleSelect.addEventListener('change', updateAccountForm);
    updateAccountForm();
</script>

@endsection
