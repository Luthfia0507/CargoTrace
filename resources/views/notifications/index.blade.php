
@extends('layouts.app')

@section('title', 'Notifications')
@section('page-heading', 'Notifications')

@section('content')
<style>
    .page-card {
        background: white;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(40,100,140,.06);
    }
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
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
    .notification {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 17px;
        border: 1px solid #e4eff7;
        border-radius: 13px;
        margin-bottom: 12px;
        background: #fff;
    }
    .notification.unread {
        background: #f0f9ff;
        border-color: #b9e8ff;
    }
    .notification h3 {
        color: #193d59;
        font-size: 14px;
        font-weight: 900;
        margin-bottom: 5px;
    }
    .notification p {
        color: #52758f;
        font-size: 13px;
        line-height: 1.6;
    }
    .notification small {
        color: #829db1;
        font-size: 11px;
        display: block;
        margin-top: 7px;
    }
    .status-pill {
        display: inline-block;
        margin-top: 8px;
        padding: 4px 9px;
        border-radius: 20px;
        background: #dff7ec;
        color: #278a69;
        font-size: 10px;
        font-weight: 900;
    }
    .unread .status-pill {
        background: #dff3ff;
        color: #168dc9;
    }
    .action-button {
        border: 0;
        border-radius: 9px;
        padding: 9px 12px;
        background: #269ed9;
        color: white;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        white-space: nowrap;
        height: fit-content;
    }
    .action-button:hover {
        background: #193d59;
    }
    .empty-state {
        text-align: center;
        padding: 55px 15px;
        color: #829db1;
    }
    .empty-state strong {
        display: block;
        color: #193d59;
        margin-bottom: 7px;
    }
    .success-message {
        padding: 12px 15px;
        background: #dff7ec;
        color: #278a69;
        border-radius: 10px;
        margin-bottom: 15px;
        font-size: 13px;
        font-weight: 800;
    }
    .pagination {
        margin-top: 20px;
    }
</style>

<div class="page-card">
    <div class="page-heading">
        <div>
            <h2>Notifications</h2>
            <p>Informasi terbaru mengenai aktivitas pengiriman CargoTrace.</p>
        </div>

        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="action-button">
                Mark All as Read
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    @forelse($notifications as $notification)
        <div class="notification {{ $notification->read_at ? '' : 'unread' }}">
            <div>
                <h3>{{ $notification->title }}</h3>
                <p>{{ $notification->message }}</p>

                @if($notification->shipment)
                    <small>
                        Tracking Number:
                        {{ $notification->shipment->tracking_number }}
                    </small>
                @endif

                <small>
                    {{ $notification->created_at?->format('d M Y, H:i') }}
                </small>

                <span class="status-pill">
                    {{ $notification->read_at ? 'Already Read' : 'New Notification' }}
                </span>
            </div>

            @if(!$notification->read_at)
                <form action="{{ route('notifications.read', $notification) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="action-button">
                        Mark Read
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <div style="font-size:38px;margin-bottom:12px;">🔔</div>
            <strong>No Notifications Yet</strong>
            Belum ada notifikasi untuk akun ini.
        </div>
    @endforelse

    <div class="pagination">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
