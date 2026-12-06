
@extends('layouts.app')

@section('title', 'Ekspedisi')
@section('page-heading', 'Manajemen Ekspedisi')

@push('styles')
<style>
.carrier-page { color:#334155; }
.carrier-header { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:22px; }
.carrier-header h2 { font-size:21px; margin:0 0 5px; }
.carrier-header p { color:#8492a6; margin:0; font-size:13px; }
.carrier-btn { display:inline-block; padding:10px 16px; border-radius:9px; background:#62b6e8; color:white; text-decoration:none; font-size:13px; font-weight:700; border:0; cursor:pointer; }
.carrier-card { background:white; border:1px solid #e8eff5; border-radius:13px; padding:20px; overflow-x:auto; }
.carrier-table { width:100%; border-collapse:collapse; min-width:650px; }
.carrier-table th { text-align:left; padding:13px 12px; color:#8492a6; font-size:11px; text-transform:uppercase; border-bottom:1px solid #edf1f5; }
.carrier-table td { padding:15px 12px; border-bottom:1px solid #f0f3f7; font-size:13px; }
.carrier-table tr:last-child td { border-bottom:0; }
.carrier-code { background:#edf7fd; color:#3995ca; padding:5px 9px; border-radius:6px; font-weight:700; }
.status { padding:5px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.active { background:#e5f8ef; color:#29976a; }
.inactive { background:#f1f3f5; color:#7b8794; }
.actions {
    display:flex;
    gap:7px;
    align-items:center;
}

.action, .delete-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:7px 11px;
    border-radius:7px;
    text-decoration:none;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
    border:0;
    transition:0.2s ease;
}

.action.view {
    background:#eaf5fd;
    color:#398fc2;
}

.action.edit {
    background:#fff5df;
    color:#c58b27;
}

.delete-btn {
    background:#fff0f1;
    color:#dc6672;
}

.action:hover, .delete-btn:hover {
    filter:brightness(0.96);
    transform:translateY(-1px);
}

.alert-success { padding:12px 15px; background:#e8f8ef; color:#24885d; border-radius:9px; margin-bottom:15px; font-size:13px; }
.pagination-wrap {
    margin-top: 18px;
}

.pagination-wrap nav {
    display: flex;
    justify-content: flex-end;
}

.pagination-wrap svg {
    width: 16px !important;
    height: 16px !important;
    display: inline-block;
}

.pagination-wrap a,
.pagination-wrap span {
    font-size: 13px;
}
</style>
@endpush

@section('content')
<div class="carrier-page">
    <div class="carrier-header">
        <div>
            <h2>Daftar Ekspedisi</h2>
            <p>Kelola mitra pengiriman dan logistik Anda.</p>
        </div>
        <a href="{{ route('carriers.create') }}" class="carrier-btn">+ Add Carriers</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="carrier-card">
        <table class="carrier-table">
            <thead>
                <tr>
                    <th>Nama Ekspedisi</th>
                    <th>Kode</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($carriers as $carrier)
                    <tr>
                        <td><strong>{{ $carrier->name }}</strong></td>
                        <td><span class="carrier-code">{{ $carrier->code }}</span></td>
                        <td>{{ $carrier->contact_email ?: '-' }}</td>
                        <td>{{ $carrier->phone ?: '-' }}</td>
                        <td>
                            <span class="status {{ $carrier->is_active ? 'active' : 'inactive' }}">
                                {{ $carrier->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <<td>
                            <div class="actions">
                                <a class="action view" href="{{ route('carriers.show', $carrier) }}">View</a>

                                <a class="action edit" href="{{ route('carriers.edit', $carrier) }}">Edit</a>

                                <form action="{{ route('carriers.destroy', $carrier) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus ekspedisi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:35px;color:#94a3b8;">
                            Belum ada data ekspedisi. Silakan tambahkan ekspedisi pertama Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $carriers->links() }}
        </div>
    </div>
</div>
@endsection
