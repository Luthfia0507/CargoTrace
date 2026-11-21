
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Detail | CargoTrace</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f3f8ff;
            color: #3c5c72;
            padding: 30px;
        }

        .container { max-width: 1100px; margin: auto; }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #269ed9;
            text-decoration: none;
            font-weight: 900;
            font-size: 13px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        h1 { color: #193d59; font-size: 26px; font-weight: 900; }
        .sub { color: #829db1; font-size: 12px; margin-top: 5px; }

        .tracking {
            color: #218fc5;
            font-size: 14px;
            font-weight: 900;
        }

        .panel {
            background: white;
            border: 1px solid #e5eff7;
            border-radius: 18px;
            padding: 23px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(57,108,145,.045);
        }

        .panel h2 {
            color: #193d59;
            font-size: 16px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .notice {
            padding: 13px 16px;
            border-radius: 11px;
            margin-bottom: 17px;
            background: #dff7ec;
            color: #278a69;
            font-size: 12px;
            font-weight: 800;
        }

        .error-notice {
            background: #ffe5e5;
            color: #bd5555;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 12px;
            background: #d9f2ff;
            color: #188dc7;
            font-size: 10px;
            font-weight: 900;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .info-label {
            display: block;
            color: #829db1;
            font-size: 10px;
            font-weight: 900;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .info-value {
            color: #3c5c72;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .route-box {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
            background: #f2f9ff;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .route-place:last-child { text-align: right; }
        .route-place strong { color: #193d59; font-size: 15px; }
        .route-place small { display: block; color: #829db1; font-size: 11px; margin-top: 4px; }
        .route-arrow { color: #269ed9; font-size: 22px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field.full { grid-column: 1 / -1; }

        label {
            font-size: 11px;
            font-weight: 900;
            color: #58778f;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid #dceaf4;
            background: #fbfdff;
            border-radius: 10px;
            padding: 11px 13px;
            font-family: inherit;
            color: #3c5c72;
            font-size: 12px;
            outline: none;
        }

        textarea { min-height: 75px; resize: vertical; }
        input:focus, select:focus, textarea:focus { border-color: #58bdeb; }

        .btn {
            display: inline-block;
            border: 0;
            background: #269ed9;
            color: white;
            border-radius: 10px;
            padding: 11px 17px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 900;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover { background: #168bc5; }
        .btn-green { background: #43a98b; }
        .btn-green:hover { background: #318c72; }

        .timeline {
            border-left: 2px solid #dceefa;
            margin-left: 9px;
            padding-left: 22px;
        }

        .event {
            position: relative;
            padding-bottom: 22px;
        }

        .event:last-child { padding-bottom: 0; }

        .event::before {
            content: '';
            position: absolute;
            left: -29px;
            top: 4px;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #58bdeb;
            border: 3px solid #e5f6ff;
        }

        .event strong {
            display: block;
            color: #193d59;
            font-size: 12px;
            font-weight: 900;
        }

        .event p {
            color: #64849c;
            font-size: 11px;
            margin-top: 4px;
        }

        .event small {
            display: block;
            color: #9aafbe;
            font-size: 10px;
            margin-top: 5px;
        }

        .exception {
            border: 1px solid #edf1f5;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 12px;
        }

        .exception strong { color: #193d59; font-size: 12px; }
        .exception p { color: #829db1; font-size: 11px; margin: 6px 0; }
        .exception small { color: #829db1; font-size: 10px; }

        .exception-status {
            font-size: 9px;
            font-weight: 900;
            border-radius: 20px;
            padding: 5px 9px;
            background: #ffe5d8;
            color: #c76d4c;
        }

        .resolved {
            background: #d9f6e9;
            color: #278a69;
        }

        .exception-head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
        }

        .resolve-form { margin-top: 10px; }

        .empty {
            color: #829db1;
            font-size: 12px;
            padding: 15px 0;
        }

        @media(max-width: 700px) {
            body { padding: 17px; }
            .header { align-items: flex-start; flex-direction: column; }
            .info-grid { grid-template-columns: repeat(2, 1fr); }
            .route-box { grid-template-columns: 1fr; }
            .route-place:last-child { text-align: left; }
            .route-arrow { transform: rotate(90deg); }
            .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('shipments.index') }}" class="back">← Back to Shipments</a>

    <div class="header">
        <div>
            <h1>Shipment Detail 📦</h1>
            <p class="sub">Complete shipment information and tracking history</p>
        </div>

        <div class="tracking">{{ $shipment->tracking_number }}</div>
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
        <h2>Shipment Overview</h2>

        <div class="route-box">
            <div class="route-place">
                <span class="info-label">Origin</span>
                <strong>{{ $shipment->origin->name ?? '-' }}</strong>
                <small>{{ $shipment->origin->country ?? '-' }}</small>
            </div>

            <div class="route-arrow">➜</div>

            <div class="route-place">
                <span class="info-label">Destination</span>
                <strong>{{ $shipment->destination->name ?? '-' }}</strong>
                <small>{{ $shipment->destination->country ?? '-' }}</small>
            </div>
        </div>

        <div class="info-grid">
            <div>
                <span class="info-label">Current Status</span>
                <span class="status">{{ ucwords(str_replace('_', ' ', $shipment->status)) }}</span>
            </div>

            <div>
                <span class="info-label">Sender</span>
                <div class="info-value">{{ $shipment->sender->name ?? '-' }}</div>
            </div>

            <div>
                <span class="info-label">Recipient</span>
                <div class="info-value">{{ $shipment->recipient->name ?? '-' }}</div>
            </div>

            <div>
                <span class="info-label">Carrier</span>
                <div class="info-value">{{ $shipment->carrier->name ?? 'Not assigned' }}</div>
            </div>

            <div>
                <span class="info-label">Transport Mode</span>
                <div class="info-value">{{ strtoupper($shipment->transport_mode) }}</div>
            </div>

            <div>
                <span class="info-label">Estimated Delivery</span>
                <div class="info-value">
                    {{ $shipment->estimated_delivery_at ? \Carbon\Carbon::parse($shipment->estimated_delivery_at)->format('d M Y') : 'Not set' }}
                </div>
            </div>

            <div>
                <span class="info-label">Weight</span>
                <div class="info-value">{{ $shipment->weight ?? '-' }} KG</div>
            </div>

            <div>
                <span class="info-label">Declared Value</span>
                <div class="info-value">
                    {{ $shipment->declared_value !== null ? number_format((float) $shipment->declared_value, 2) . ' ' . $shipment->currency : '-' }}
                </div>
            </div>

            <div>
                <span class="info-label">Delivered At</span>
                <div class="info-value">
                    {{ $shipment->delivered_at ? \Carbon\Carbon::parse($shipment->delivered_at)->format('d M Y H:i') : '-' }}
                </div>
            </div>

            <div>
                <span class="info-label">Package Description</span>
                <div class="info-value">{{ $shipment->package_description ?? '-' }}</div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'operator']))
        @if(count($allowedNextStatuses) > 0)
            <div class="panel">
                <h2>Update Shipment Status</h2>

                <form action="{{ route('shipments.status', $shipment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="field">
                            <label>Next Status</label>
                            <select name="status" required>
                                <option value="">Select next status</option>
                                @foreach($allowedNextStatuses as $nextStatus)
                                    <option value="{{ $nextStatus }}">
                                        {{ ucwords(str_replace('_', ' ', $nextStatus)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>Current Location (optional)</label>
                            <select name="location_id">
                                <option value="">Select location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}">
                                        {{ $location->name }} - {{ $location->country }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field full">
                            <label>Event Description</label>
                            <textarea name="description" placeholder="Describe the shipment progress..."></textarea>
                        </div>

                        <div class="field full">
                            <button class="btn" type="submit">Save Status Update</button>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <div class="panel">
                <h2>Shipment Status</h2>
                <p class="empty">This shipment has reached a terminal status. No further status changes are allowed.</p>
            </div>
        @endif
    @endif

    <div class="panel">
        <h2>Tracking Timeline</h2>

        @forelse($shipment->events as $event)
            <div class="timeline">
                <div class="event">
                    <strong>{{ ucwords(str_replace('_', ' ', $event->status)) }}</strong>
                    <p>{{ $event->description ?? 'Shipment event recorded.' }}</p>
                    <small>
                        {{ \Carbon\Carbon::parse($event->event_time)->format('d M Y, H:i') }}
                        · {{ $event->location->name ?? 'Location not specified' }}
                        · {{ $event->updatedBy->name ?? 'System' }}
                    </small>
                </div>
            </div>
        @empty
            <p class="empty">No tracking events recorded yet.</p>
        @endforelse
    </div>

    <div class="panel">
        <h2>Shipment Exceptions</h2>

        @forelse($shipment->exceptions as $exception)
            <div class="exception">
                <div class="exception-head">
                    <strong>{{ ucwords(str_replace('_', ' ', $exception->type)) }}</strong>

                    <span class="exception-status {{ $exception->status === 'resolved' ? 'resolved' : '' }}">
                        {{ strtoupper($exception->status) }} · {{ strtoupper($exception->severity) }}
                    </span>
                </div>

                <p>{{ $exception->description }}</p>

                <small>
                    @if($exception->resolved_at)
                        Resolved at {{ \Carbon\Carbon::parse($exception->resolved_at)->format('d M Y H:i') }}
                        by {{ $exception->resolvedBy->name ?? 'User' }}
                    @else
                        Awaiting resolution
                    @endif
                </small>

                @if($exception->status === 'open' && auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'operator']))
                    <form class="resolve-form"
                        action="{{ route('shipments.exceptions.resolve', [$shipment, $exception]) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-green" type="submit">Mark as Resolved</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="empty">No exceptions recorded for this shipment.</p>
        @endforelse

        @if(auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'operator']))
            <h2 style="margin-top: 25px;">Report New Exception</h2>

            <form action="{{ route('shipments.exceptions.store', $shipment) }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="field">
                        <label>Exception Type</label>
                        <select name="type" required>
                            <option value="">Select type</option>
                            <option value="customs_hold">Customs Hold</option>
                            <option value="weather_delay">Weather Delay</option>
                            <option value="documentation_issue">Documentation Issue</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Severity</label>
                        <select name="severity" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>

                    <div class="field full">
                        <label>Description</label>
                        <textarea name="description" required placeholder="Describe the issue..."></textarea>
                    </div>

                    <div class="field full">
                        <button type="submit" class="btn">Report Exception</button>
                    </div>
                </div>
            </form>
        @endif
    </div>

</div>

</body>
</html>
