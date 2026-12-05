@extends('layouts.app')

@section('title', 'Pelanggan')
@section('page-heading', 'Manajemen Pelanggan')

@section('content')

<style>
    .customer-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .customer-heading h1 {
        color:#193d59;
        font-size:27px;
        font-weight:900;
    }

    .customer-heading p {
        color:#829db1;
        font-size:13px;
        margin-top:5px;
    }

    .primary-btn {
        display:inline-block;
        background:#269ed9;
        color:white;
        padding:12px 18px;
        border-radius:10px;
        text-decoration:none;
        font-size:12px;
        font-weight:900;
        border:0;
        cursor:pointer;
    }

    .customer-toolbar {
        display:flex;
        gap:10px;
        margin-bottom:18px;
    }

    .customer-toolbar input {
        flex:1;
        min-width:0;
        padding:12px 14px;
        border:1px solid #dceaf4;
        border-radius:10px;
        outline:none;
        font-family:inherit;
    }

    .table-card {
        background:white;
        border:1px solid #e4eff7;
        border-radius:16px;
        padding:20px;
        overflow-x:auto;
    }

    .customer-table {
        width:100%;
        min-width:900px;
        border-collapse:collapse;
    }

    .customer-table th {
        background:#f3f8ff;
        color:#7896aa;
        padding:13px;
        text-align:left;
        font-size:11px;
        text-transform:uppercase;
    }

    .customer-table td {
        padding:14px 13px;
        border-bottom:1px solid #edf3f8;
        color:#52758f;
        font-size:13px;
    }

    .customer-row {
        cursor:pointer;
        transition:background .2s;
    }

    .customer-row:hover {
        background:#f3faff;
    }

    .customer-row:focus {
        outline:2px solid #58bdeb;
        outline-offset:-2px;
    }

    .action-group {
        display:flex;
        gap:7px;
        align-items:center;
    }

    .action-btn {
        padding:7px 10px;
        border-radius:8px;
        font-size:11px;
        font-weight:900;
        text-decoration:none;
        border:0;
        cursor:pointer;
        font-family:inherit;
    }

    .edit-btn { background:#e8f5ef; color:#39966c; }
    .delete-btn { background:#ffe8e8; color:#cf6262; }

    .notice {
        padding:12px 15px;
        border-radius:10px;
        margin-bottom:15px;
        font-size:13px;
    }

    .success-notice { background:#e5f7ed; color:#32845d; }
    .error-notice { background:#fff0f0; color:#c65e5e; }

    .credential-notice {
        background:#eaf7ff;
        border:1px solid #ccecff;
        color:#31536c;
        padding:18px;
        border-radius:13px;
        margin-bottom:18px;
    }

    .credential-notice h3 {
        margin:0 0 8px;
        color:#193d59;
        font-size:16px;
    }

    .credential-row {
        display:flex;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        padding:8px 0;
        border-bottom:1px solid #d8edf9;
        font-size:13px;
    }

    .credential-row:last-of-type {
        border-bottom:0;
    }

    .credential-value {
        font-weight:900;
        color:#168dc9;
        overflow-wrap:anywhere;
    }

    .credential-warning {
        margin-top:12px;
        font-size:11px;
        line-height:1.6;
        color:#718da2;
    }

    .account-badge {
        display:inline-block;
        padding:6px 9px;
        border-radius:20px;
        background:#e0f7eb;
        color:#278a69;
        font-size:10px;
        font-weight:900;
    }

    .empty-state {
        padding:40px;
        text-align:center;
        color:#829db1;
    }
</style>

<div class="customer-heading">
    <div>
        <h1>Manajemen Pelanggan 👥</h1>
        <p>Kelola data pengirim dan penerima dalam proses pengiriman.</p>
    </div>

    <a href="{{ route('customers.create') }}" class="primary-btn">
        + Add Customer
    </a>
</div>

@if(session('success'))
    <div class="notice success-notice">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="notice error-notice">{{ session('error') }}</div>
@endif

@if(session('newCustomerCredentials'))
    @php $credentials = session('newCustomerCredentials'); @endphp

    <div class="credential-notice">
        <h3>🎉 Akun Customer Berhasil Dibuat</h3>

        <p style="font-size:12px;margin-bottom:12px;">
            Simpan informasi login berikut dan berikan kepada Customer.
        </p>

        <div class="credential-row">
            <span>Nama Customer</span>
            <strong>{{ $credentials['name'] }}</strong>
        </div>

        <div class="credential-row">
            <span>Username</span>
            <span class="credential-value">{{ $credentials['username'] }}</span>
        </div>

        <div class="credential-row">
            <span>Password awal</span>
            <span class="credential-value">{{ $credentials['password'] }}</span>
        </div>

        <div class="credential-warning">
            Password ini hanya ditampilkan setelah akun dibuat. Pastikan Customer menyimpannya dengan aman.
        </div>
    </div>
@endif

<div class="customer-toolbar">
    <form action="{{ route('customers.index') }}" method="GET"
          style="display:flex;gap:10px;width:100%;">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama, email, nomor telepon, atau perusahaan..."
        >

        <button type="submit" class="primary-btn">Search</button>

        @if($search)
            <a href="{{ route('customers.index') }}"
               class="primary-btn"
               style="background:#eaf2f8;color:#52758f;">
                Atur Ulang
            </a>
        @endif
    </form>
</div>

<div class="table-card">
    @if($customers->count())
        <table class="customer-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Perusahaan</th>
                    <th>Kontak</th>
                    <th>Negara</th>
                    <th>Jumlah Pengiriman</th>
                    <th>Akun Login</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($customers as $customer)
                    <tr
                        class="customer-row"
                        data-href="{{ route('customers.show', $customer) }}"
                        tabindex="0"
                        role="link"
                        aria-label="Lihat detail {{ $customer->name }}"
                    >
                        <td>
                            <strong>{{ $customer->name }}</strong>
                            <div style="font-size:11px;color:#91a8b8;margin-top:4px;">
                                {{ $customer->email ?? 'Email tidak tersedia' }}
                            </div>
                        </td>

                        <td>{{ $customer->company ?? '-' }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ $customer->country }}</td>

                        <td>
                            {{ $customer->shipments_sent_count + $customer->shipments_received_count }}
                        </td>

                        <td>
                            @if($customer->user)
                                <span class="account-badge">
                                    {{ $customer->user->username }}
                                </span>
                            @else
                                <span style="color:#c87540;font-size:11px;">
                                    Belum tersedia
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="action-group">
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('customers.destroy', $customer) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:20px;">
            {{ $customers->links() }}
        </div>
    @else
        <div class="empty-state">
            <div style="font-size:35px;margin-bottom:10px;">👥</div>
            <strong>Data pelanggan tidak ditemukan</strong>
            <p>Coba gunakan kata kunci lain atau tambahkan pelanggan baru.</p>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.customer-row').forEach(function (row) {
        function openCustomer(event) {
            if (event.target.closest('a, button, form, input, select, textarea')) {
                return;
            }

            window.location.href = row.dataset.href;
        }

        row.addEventListener('click', openCustomer);

        row.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                window.location.href = row.dataset.href;
            }
        });
    });
});
</script>

@endsection