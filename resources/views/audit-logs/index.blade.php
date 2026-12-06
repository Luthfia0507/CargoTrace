
@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-heading', 'Audit Logs')

@section('content')
<style>
    .page-card {
        background: white;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(40,100,140,.06);
    }
    .page-heading {
        margin-bottom: 22px;
    }
    .page-heading h2 {
        color: #193d59;
        font-size: 21px;
        font-weight: 900;
    }
    .page-heading p {
        color: #829db1;
        font-size: 12px;
        margin-top: 4px;
    }
    .table-wrap {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }
    th {
        background: #f0f8ff;
        color: #52758f;
        text-align: left;
        padding: 13px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }
    td {
        padding: 14px 13px;
        border-bottom: 1px solid #e4eff7;
        color: #52758f;
        font-size: 12px;
        vertical-align: top;
    }
    td strong {
        color: #193d59;
    }
    .action-tag {
        display: inline-block;
        padding: 5px 9px;
        background: #e0f4ff;
        color: #168dc9;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 900;
    }
    .empty-state {
        text-align: center;
        padding: 45px;
        color: #829db1;
    }
    .pagination {
        margin-top: 20px;
    }

    .pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block;
    }

    .pagination a,
    .pagination span {
        font-size: 13px;
    }
</style>

<div class="page-card">
    <div class="page-heading">
        <h2>Audit Logs</h2>
        <p>Riwayat aktivitas pengguna yang tercatat di dalam sistem CargoTrace.</p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Actor</th>
                    <th>Action</th>
                    <th>Entity</th>
                    <th>IP Address</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $logs->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $log->actor_name ?? 'System / Unknown' }}</strong>
                        </td>
                        <td>
                            <span class="action-tag">{{ $log->action }}</span>
                        </td>
                        <td>
                            {{ class_basename($log->entity_type) }}
                            #{{ $log->entity_id }}
                        </td>
                        <td>{{ $log->ip_address ?? '-' }}</td>
                        <td>
                            {{ $log->created_at
                                ? \Illuminate\Support\Carbon::parse($log->created_at)->format('d M Y, H:i')
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                Belum ada aktivitas yang tercatat.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $logs->links() }}
    </div>
</div>
@endsection
