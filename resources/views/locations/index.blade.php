
@extends('layouts.app')

@section('title', 'Lokasi')
@section('page-heading', 'Lokasi')

@section('content')

<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .page-heading h1 {
        color: #193d59;
        font-size: 27px;
        font-weight: 900;
    }

    .page-heading p {
        color: #829db1;
        font-size: 13px;
        margin-top: 5px;
    }

    .primary-btn {
        background: #269ed9;
        color: white;
        padding: 12px 19px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 900;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .primary-btn:hover {
        background: #168dc9;
    }

    .table-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 17px;
        padding: 22px;
        overflow-x: auto;
    }

    .location-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .location-table th {
        background: #f3f8ff;
        color: #7896aa;
        padding: 13px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
    }

    .location-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf3f8;
        color: #52758f;
        font-size: 13px;
    }

    .action-group {
        display: flex;
        gap: 8px;
    }

    .action-btn {
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 900;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .edit-btn {
        background: #e0f3ff;
        color: #168dc9;
    }

    .delete-btn {
        background: #ffe8e8;
        color: #cf6262;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #829db1;
        font-size: 13px;
    }

    .notice {
        margin-bottom: 18px;
    }
</style>

<div class="page-heading">
    <div>
        <h1>Daftar Lokasi</h1>
        <p>Kelola lokasi asal, tujuan, dan titik transit pengiriman.</p>
    </div>

    <a href="{{ route('locations.create') }}" class="primary-btn">
        + Tambah Lokasi
    </a>
</div>

@if(session('success'))
    <div class="notice">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="notice error-notice">
        {{ session('error') }}
    </div>
@endif

<div class="table-card">

    @if($locations->count())

        <table class="location-table">
            <thead>
                <tr>
                    @foreach($columns as $column)
                        <th>
                            {{ [
                                'name' => 'Nama Lokasi',
                                'code' => 'Kode Lokasi',
                                'city' => 'Kota',
                                'state' => 'Provinsi',
                                'country' => 'Negara',
                                'address' => 'Alamat',
                                'postal_code' => 'Kode Pos',
                                'latitude' => 'Garis Lintang',
                                'longitude' => 'Garis Bujur',
                                'created_at' => 'Tanggal Dibuat',
                                'updated_at' => 'Terakhir Diperbarui',
                            ][$column] ?? ucwords(str_replace('_', ' ', $column)) }}
                        </th>
                    @endforeach
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($locations as $location)
                    <tr>
                        @foreach($columns as $column)
                            <td>
                                {{ $location->$column ?? '-' }}
                            </td>
                        @endforeach

                        <td>
                            <div class="action-group">
                                <a href="{{ route('locations.edit', $location->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('locations.destroy', $location->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')">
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
            {{ $locations->links() }}
        </div>

    @else

        <div class="empty-state">
            <div style="font-size:35px;margin-bottom:10px;">🌍</div>
            <strong>Lokasi Belum Tersedia</strong>
            <p>Silakan tambahkan lokasi pertama Anda.</p>
        </div>

    @endif

</div>

@endsection
