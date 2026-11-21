
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipments | CargoTrace</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f3f8ff;
            color: #3c5c72;
            padding: 35px;
        }

        .container { max-width: 1250px; margin: auto; }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .top h1 { color: #193d59; font-size: 27px; font-weight: 900; }
        .top p { color: #829db1; font-size: 13px; margin-top: 4px; }

        .back {
            color: #2997cc;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            display: inline-block;
            margin-bottom: 20px;
        }

        .add-btn {
            background: #269ed9;
            color: white;
            text-decoration: none;
            padding: 12px 19px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 900;
            box-shadow: 0 5px 15px rgba(38,158,217,.2);
        }

        .add-btn:hover { background: #168bc5; }

        .notice {
            padding: 13px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 800;
            background: #dff7ec;
            color: #278a69;
        }

        .error-notice {
            background: #ffe5e5;
            color: #bd5555;
        }

        .panel {
            background: white;
            border: 1px solid #e5eff7;
            border-radius: 20px;
            padding: 23px;
            box-shadow: 0 8px 25px rgba(57,108,145,.055);
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 12px 14px;
            border: 1px solid #dceaf4;
            border-radius: 11px;
            outline: none;
            font-family: inherit;
            color: #3c5c72;
            background: #fbfdff;
            font-size: 12px;
        }

        input { flex: 1; min-width: 180px; }
        select { min-width: 160px; }

        input:focus, select:focus { border-color: #58bdeb; }

        .filter-btn {
            border: 0;
            background: #e0f3ff;
            color: #218fc5;
            padding: 11px 19px;
            border-radius: 11px;
            font-family: inherit;
            font-weight: 900;
            cursor: pointer;
        }

        .reset {
            display: flex;
            align-items: center;
            color: #829db1;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            padding: 0 8px;
        }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; white-space: nowrap; }

        th {
            background: #f2f9ff;
            color: #64849c;
            padding: 14px;
            font-size: 10px;
            text-align: left;
        }

        td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf3f8;
            font-size: 12px;
            font-weight: 700;
        }

        .tracking {
            color: #218fc5;
            font-weight: 900;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 6px 10px;
            font-size: 9px;
            font-weight: 900;
        }

        .in_transit { background: #d9f2ff; color: #188dc7; }
        .delivered { background: #d9f6e9; color: #278a69; }
        .delayed { background: #ffe5d6; color: #c87540; }
        .booked { background: #e9e5ff; color: #7163bc; }
        .created, .pending { background: #edf1f5; color: #73899b; }

        .detail {
            text-decoration: none;
            color: #269ed9;
            font-weight: 900;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #829db1;
        }

        .pagination { margin-top: 20px; }

        @media(max-width: 650px) {
            body { padding: 18px; }
            .top { align-items: flex-start; flex-direction: column; }
            .add-btn { display: inline-block; }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back">← Back to Dashboard</a>

    <div class="top">
        <div>
            <h1>Shipment Management 📦</h1>
            <p>Manage and monitor all registered shipments.</p>
        </div>

        @if(auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'operator']))
            <a href="{{ route('shipments.create') }}" class="add-btn">+ New Shipment</a>
        @endif
    </div>

    @if(session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="notice error-notice">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="panel">

        <form action="{{ route('shipments.index') }}" method="GET" class="filters">
            <input
                type="text"
                name="search"
                placeholder="Search tracking number or customer..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Status</option>
                @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELAYED', 'DELIVERED', 'CANCELLED'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="filter-btn">Filter</button>
            <a href="{{ route('shipments.index') }}" class="reset">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>TRACKING NUMBER</th>
                        <th>SENDER</th>
                        <th>RECIPIENT</th>
                        <th>ORIGIN</th>
                        <th>DESTINATION</th>
                        <th>CARRIER</th>
                        <th>STATUS</th>
                        <th>DETAIL</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($shipments as $shipment)
                        @php
                            $statusClass = strtolower($shipment->status ?? 'pending');
                        @endphp

                        <tr>
                            <td class="tracking">{{ $shipment->tracking_number }}</td>
                            <td>{{ $shipment->sender->name ?? '-' }}</td>
                            <td>{{ $shipment->recipient->name ?? '-' }}</td>
                            <td>{{ $shipment->origin->name ?? '-' }}</td>
                            <td>{{ $shipment->destination->name ?? '-' }}</td>
                            <td>{{ $shipment->carrier->name ?? '-' }}</td>
                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ ucwords(str_replace('_', ' ', $shipment->status)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('shipments.show', $shipment) }}" class="detail">
                                    View →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                No shipment data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $shipments->links() }}
        </div>

    </div>
</div>

</body>
</html>
