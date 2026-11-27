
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
        min-width:750px;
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

    .view-btn { background:#e6f5ff; color:#168dc9; }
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
    <div class="notice success-notice">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="notice error-notice">
        {{ session('error') }}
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
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($customers as $customer)
                    <tr>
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
                            <div class="action-group">

                                <a href="{{ route('customers.show', $customer) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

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

@endsection
