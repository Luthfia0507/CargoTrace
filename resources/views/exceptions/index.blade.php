
@extends('layouts.app')

@section('title', 'Kendala Pengiriman')
@section('page-heading', 'Kendala Pengiriman')

@section('content')

<style>
    .page-heading {
        margin-bottom: 25px;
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 5px 18px rgba(40,100,140,.04);
    }

    .stat-card span {
        color: #829db1;
        font-size: 12px;
        font-weight: 800;
    }

    .stat-card h2 {
        color: #193d59;
        font-size: 29px;
        font-weight: 900;
        margin-top: 8px;
    }

    .table-card {
        background: white;
        border: 1px solid #e4eff7;
        border-radius: 17px;
        padding: 22px;
        overflow-x: auto;
    }

    .table-heading {
        color: #193d59;
        font-size: 17px;
        font-weight: 900;
        margin-bottom: 20px;
    }

    .exception-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .exception-table th {
        background: #f3f8ff;
        color: #7896aa;
        padding: 13px;
        font-size: 11px;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .exception-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #edf3f8;
        font-size: 13px;
        color: #52758f;
    }

    .tracking-code {
        color: #168dc9;
        font-weight: 900;
        text-decoration: none;
    }

    .tracking-code:hover {
        text-decoration: underline;
    }

    .status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 900;
        text-transform: capitalize;
    }

    .status-open {
        background: #fff0dc;
        color: #c17b2e;
    }

    .status-resolved {
        background: #dff7ec;
        color: #278a69;
    }

    .severity-high {
        color: #d35454;
        font-weight: 900;
    }

    .severity-medium {
        color: #c18a35;
        font-weight: 900;
    }

    .severity-low {
        color: #269ed9;
        font-weight: 900;
    }

    .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #829db1;
    }

    .empty-state strong {
        display: block;
        color: #193d59;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .pagination {
        margin-top: 20px;
    }

    @media(max-width: 700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-heading">
    <h1>Exceptions Shipments</h1>
    <p>Pantau dan tinjau masalah serta kendala dalam proses pengiriman.</p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <span>Total Kendala</span>
        <h2>{{ $totalExceptions }}</h2>
    </div>

    <div class="stat-card">
        <span>Kendala belum ditangani</span>
        <h2>{{ $openExceptions }}</h2>
    </div>

    <div class="stat-card">
        <span>kendala Selesai</span>
        <h2>{{ $resolvedExceptions }}</h2>
    </div>

</div>

<div class="table-card">

    <div class="table-heading">Daftar kendala</div>

    @if($exceptions->count() > 0)

        <table class="exception-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Resi</th>
                    <th>Jenis kendala</th>
                    <th>Tingkat Keparahan</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($exceptions as $index => $exception)
                    <tr>
                        <td>{{ $exceptions->firstItem() + $index }}</td>

                        <td>
                            <a class="tracking-code"
                               href="{{ route('shipments.show', $exception->shipment_id) }}">
                                {{ $exception->tracking_number }}
                            </a>
                        </td>

                        <td>{{ ucfirst(str_replace('_', ' ', $exception->type)) }}</td>

                        <td>
                            <span class="severity-{{ strtolower($exception->severity) }}">
                                {{ ucfirst($exception->severity) }}
                            </span>
                        </td>

                        <td>
                            <span class="status status-{{ strtolower($exception->status) }}">
                                {{ ucfirst($exception->status) }}
                            </span>
                        </td>

                        <td>{{ $exception->description ?: '-' }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($exception->created_at)->format('d M Y') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $exceptions->links() }}
        </div>

    @else

        <div class="empty-state">
            <strong>Tidak Ada kendala Pengiriman</strong>
            Saat ini belum ada kendala pengiriman yang tercatat.
        </div>

    @endif

</div>

@endsection
