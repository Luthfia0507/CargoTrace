<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\EtaService;
use App\Services\ExceptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CargoTraceApiController extends Controller
{
    public function __construct(
        private ShipmentService $shipmentService,
        private TrackingService $trackingService,
        private EtaService $etaService,
        private ExceptionService $exceptionService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS
    |--------------------------------------------------------------------------
    */

    private function user(Request $request): ?User
    {
        $user = $request->attributes->get('api_user');

        return $user instanceof User ? $user : null;
    }

    private function role(Request $request): string
    {
        return strtolower($this->user($request)?->role?->name ?? '');
    }

    private function isOwner(Request $request, Shipment $shipment): bool
    {
        // Customer bersama menggunakan verifikasi tracking melalui web.
        // API shipment hanya dapat diakses Admin dan Operator.
        return $this->canManageShipments($request);
    }

    private function canManageShipments(Request $request): bool
    {
        return in_array(
            $this->role($request),
            ['admin', 'operator'],
            true
        );
    }

    private function isAdmin(Request $request): bool
    {
        return $this->role($request) === 'admin';
    }

    private function forbidden()
    {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to perform this action.',
        ], 403);
    }

    private function notFound()
    {
        return response()->json([
            'success' => false,
            'message' => 'Resource not found.',
        ], 404);
    }

    private function shipmentWithRelations(int $id): ?Shipment
    {
        return Shipment::with([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
            'legs',
            'events',
            'exceptions',
            'items',
        ])->find($id);
    }

    /*
    |--------------------------------------------------------------------------
    | SHIPMENTS
    |--------------------------------------------------------------------------
    */

    public function shipments(Request $request)
    {
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'carrier_id' => 'nullable|integer|exists:carriers,id',
            'origin_location_id' => 'nullable|integer|exists:locations,id',
            'destination_location_id' => 'nullable|integer|exists:locations,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'sort' => 'nullable|in:created_at,tracking_number,status',
            'direction' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = Shipment::with([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
            'legs',
        ]);

        if (!empty($validated['search'])) {
            $query->where(
                'tracking_number',
                'like',
                '%' . $validated['search'] . '%'
            );
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['carrier_id'])) {
            $query->where('carrier_id', $validated['carrier_id']);
        }

        if (!empty($validated['origin_location_id'])) {
            $query->where(
                'origin_location_id',
                $validated['origin_location_id']
            );
        }

        if (!empty($validated['destination_location_id'])) {
            $query->where(
                'destination_location_id',
                $validated['destination_location_id']
            );
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $validated['date_from']
            );
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $validated['date_to']
            );
        }

        $shipments = $query
            ->orderBy(
                $validated['sort'] ?? 'created_at',
                $validated['direction'] ?? 'desc'
            )
            ->paginate($validated['per_page'] ?? 15)
            ->withQueryString();

        $shipments->getCollection()->transform(function ($shipment) {
            $shipment->setAttribute(
                'eta_analysis',
                $this->etaService->calculate($shipment)
            );

            return $shipment;
        });

        return response()->json([
            'success' => true,
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
            'links' => [
                'first' => $shipments->url(1),
                'last' => $shipments->url($shipments->lastPage()),
                'next' => $shipments->nextPageUrl(),
                'previous' => $shipments->previousPageUrl(),
            ],
        ]);
    }

    public function storeShipment(Request $request)
    {
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'tracking_number' => 'required|string|max:255|unique:shipments,tracking_number',
            'sender_id' => 'required|exists:customers,id',
            'recipient_id' => [
                'required',
                'different:sender_id',
                'exists:customers,id',
            ],
            'carrier_id' => 'nullable|exists:carriers,id',
            'origin_location_id' => 'required|exists:locations,id',
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
            'transport_mode' => [
                'required',
                Rule::in(['land', 'sea', 'air']),
            ],
            'package_description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'declared_value' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'estimated_delivery_at' => 'nullable|date',
        ]);

        $validated['status'] = 'CREATED';
        $validated['currency'] = strtoupper(
            $validated['currency'] ?? 'USD'
        );

        $shipment = $this->shipmentService->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Shipment created successfully.',
            'data' => $shipment,
        ], 201);
    }

    public function showShipment(Request $request, int $id)
    {
        $shipment = $this->shipmentWithRelations($id);

        if (!$shipment) {
            return $this->notFound();
        }

        if (!$this->isOwner($request, $shipment)) {
            return $this->forbidden();
        }

        $shipment->setAttribute(
            'eta_analysis',
            $this->etaService->calculate($shipment)
        );

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ]);
    }

    public function updateShipment(Request $request, int $id)
    {
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $shipment = Shipment::find($id);

        if (!$shipment) {
            return $this->notFound();
        }

        $validated = $request->validate([
            'tracking_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('shipments', 'tracking_number')->ignore($id),
            ],
            'sender_id' => 'sometimes|required|exists:customers,id',
            'recipient_id' => 'sometimes|required|exists:customers,id',
            'carrier_id' => 'sometimes|nullable|exists:carriers,id',
            'origin_location_id' => 'sometimes|required|exists:locations,id',
            'destination_location_id' => 'sometimes|required|exists:locations,id',
            'transport_mode' => [
                'sometimes',
                'required',
                Rule::in(['land', 'sea', 'air']),
            ],
            'package_description' => 'sometimes|nullable|string',
            'weight' => 'sometimes|nullable|numeric|min:0',
            'declared_value' => 'sometimes|nullable|numeric|min:0',
            'currency' => 'sometimes|nullable|string|size:3',
            'estimated_delivery_at' => 'sometimes|nullable|date',
        ]);

        $senderId = $validated['sender_id'] ?? $shipment->sender_id;
        $recipientId = $validated['recipient_id'] ?? $shipment->recipient_id;

        if ((string) $senderId === (string) $recipientId) {
            return response()->json([
                'success' => false,
                'message' => 'Sender dan recipient harus berbeda.',
            ], 422);
        }

        $originId = $validated['origin_location_id']
            ?? $shipment->origin_location_id;

        $destinationId = $validated['destination_location_id']
            ?? $shipment->destination_location_id;

        if ((string) $originId === (string) $destinationId) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi asal dan tujuan harus berbeda.',
            ], 422);
        }

        if (isset($validated['currency'])) {
            $validated['currency'] = strtoupper($validated['currency']);
        }

        $shipment = $this->shipmentService->update(
            $shipment,
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated successfully.',
            'data' => $shipment,
        ]);
    }

    public function destroyShipment(Request $request, int $id)
    {
        // Admin dan Operator sama-sama boleh menghapus shipment.
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $shipment = Shipment::find($id);

        if (!$shipment) {
            return $this->notFound();
        }

        if (strtoupper($shipment->status) === 'DELIVERED') {
            return response()->json([
                'success' => false,
                'message' => 'Delivered shipments cannot be deleted.',
            ], 422);
        }

        $this->shipmentService->delete($shipment);

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TRACKING EVENTS
    |--------------------------------------------------------------------------
    */

    public function tracking(Request $request, int $id)
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return $this->notFound();
        }

        if (!$this->isOwner($request, $shipment)) {
            return $this->forbidden();
        }

        $events = DB::table('shipment_events')
            ->leftJoin(
                'locations',
                'shipment_events.location_id',
                '=',
                'locations.id'
            )
            ->where('shipment_events.shipment_id', $id)
            ->orderBy('shipment_events.event_time')
            ->orderBy('shipment_events.id')
            ->select(
                'shipment_events.*',
                'locations.name as location_name',
                'locations.city as location_city',
                'locations.country as location_country',
                'locations.latitude',
                'locations.longitude'
            )
            ->get();

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    public function storeTracking(Request $request, int $id)
    {
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $shipment = Shipment::find($id);

        if (!$shipment) {
            return $this->notFound();
        }

        $actor = $this->user($request);

        if (!$actor) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'CREATED',
                    'BOOKED',
                    'PICKED_UP',
                    'IN_TRANSIT',
                    'DELAYED',
                    'DELIVERED',
                    'CANCELLED',
                ]),
            ],
            'description' => 'nullable|string',
            'location_id' => 'nullable|exists:locations,id',
            'shipment_leg_id' => [
                'nullable',
                Rule::exists('shipment_legs', 'id')
                    ->where('shipment_id', $id),
            ],
            'event_time' => 'required|date',
        ]);

        $event = $this->trackingService->addEvent(
            $shipment,
            $validated,
            $actor
        );

        return response()->json([
            'success' => true,
            'message' => 'Tracking event created successfully.',
            'data' => $event,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | CARRIERS
    |--------------------------------------------------------------------------
    */

    public function carriers(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $query = DB::table('carriers');

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('name')->paginate(15),
        ]);
    }

    public function storeCarrier(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:carriers,code',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        $id = DB::table('carriers')->insertGetId([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Carrier created successfully.',
            'data' => DB::table('carriers')->where('id', $id)->first(),
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | LOCATIONS
    |--------------------------------------------------------------------------
    */

    public function locations(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:255',
        ]);

        $query = DB::table('locations');

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        if (!empty($validated['country'])) {
            $query->where('country', $validated['country']);
        }

        if (!empty($validated['city'])) {
            $query->where('city', $validated['city']);
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('name')->paginate(15),
        ]);
    }

    public function storeLocation(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255|unique:locations,code',
            'type' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $id = DB::table('locations')->insertGetId([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location created successfully.',
            'data' => DB::table('locations')->where('id', $id)->first(),
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | SHIPMENT EXCEPTIONS
    |--------------------------------------------------------------------------
    */

    public function exceptions(Request $request, int $id)
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return $this->notFound();
        }

        if (!$this->isOwner($request, $shipment)) {
            return $this->forbidden();
        }

        $exceptions = ShipmentException::query()
            ->where('shipment_id', $id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $exceptions->items(),
            'meta' => [
                'current_page' => $exceptions->currentPage(),
                'last_page' => $exceptions->lastPage(),
                'per_page' => $exceptions->perPage(),
                'total' => $exceptions->total(),
            ],
        ]);
    }

    public function storeException(Request $request, int $id)
    {
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $shipment = Shipment::find($id);

        if (!$shipment) {
            return $this->notFound();
        }

        $actor = $this->user($request);

        if (!$actor) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'shipment_event_id' => [
                'nullable',
                Rule::exists('shipment_events', 'id')
                    ->where('shipment_id', $id),
            ],
            'type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],
            'severity' => 'nullable|in:low,medium,high,critical',
            'description' => 'required|string',
        ]);

        // ExceptionService::create membutuhkan User sebagai actor.
        $exception = $this->exceptionService->create(
            $shipment,
            $validated,
            $actor
        );

        return response()->json([
            'success' => true,
            'message' => 'Shipment exception created successfully.',
            'data' => $exception,
        ], 201);
    }

    public function updateException(Request $request, int $id)
    {
        if (!$this->canManageShipments($request)) {
            return $this->forbidden();
        }

        $exception = ShipmentException::find($id);

        if (!$exception) {
            return $this->notFound();
        }

        $actor = $this->user($request);

        if (!$actor) {
            return $this->forbidden();
        }

        $validated = $request->validate([
            'status' => 'sometimes|required|in:open,investigating,resolved',
            'type' => [
                'sometimes',
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],
            'severity' => 'sometimes|required|in:low,medium,high,critical',
            'description' => 'sometimes|required|string',
        ]);

        // Memastikan status exception mengikuti urutan proses.
        if (isset($validated['status'])) {
            $currentStatus = strtolower($exception->status);
            $newStatus = strtolower($validated['status']);

            $allowedTransitions = [
                'open' => ['investigating'],
                'investigating' => ['resolved'],
                'resolved' => [],
            ];

            $sameStatus = $currentStatus === $newStatus;

            if (
                !$sameStatus &&
                !in_array(
                    $newStatus,
                    $allowedTransitions[$currentStatus] ?? [],
                    true
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => "Exception status tidak dapat diubah dari {$currentStatus} menjadi {$newStatus}.",
                ], 422);
            }
        }

        $exception = $this->exceptionService->update(
            $exception,
            $validated,
            $actor
        );

        return response()->json([
            'success' => true,
            'message' => 'Exception updated successfully.',
            'data' => $exception,
        ]);
    }
}
