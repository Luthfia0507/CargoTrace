<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShipmentJourneyController extends Controller
{
    /**
     * Memastikan Customer hanya melihat shipment miliknya.
     */
    private function checkShipmentAccess(Shipment $shipment): void
    {
        $user = auth()->user();

        if ($user->role?->name !== 'customer') {
            return;
        }

        $customer = $user->customer;

        abort_unless(
            $customer &&
            (
                (int) $shipment->sender_id === (int) $customer->id ||
                (int) $shipment->recipient_id === (int) $customer->id
            ),
            404
        );
    }

    /**
     * Menampilkan tahapan perjalanan Shipment.
     */
    public function index(Shipment $shipment)
    {
        $this->checkShipmentAccess($shipment);

        $legs = DB::table('shipment_legs as legs')
            ->leftJoin('carriers', 'carriers.id', '=', 'legs.carrier_id')
            ->join('locations as origin', 'origin.id', '=', 'legs.origin_location_id')
            ->join('locations as destination', 'destination.id', '=', 'legs.destination_location_id')
            ->where('legs.shipment_id', $shipment->id)
            ->select(
                'legs.*',
                'carriers.name as carrier_name',
                'origin.name as origin_name',
                'origin.address as origin_address',
                'origin.city as origin_city',
                'origin.state as origin_state',
                'origin.country as origin_country',
                'origin.latitude as origin_latitude',
                'origin.longitude as origin_longitude',
                'destination.name as destination_name',
                'destination.address as destination_address',
                'destination.city as destination_city',
                'destination.state as destination_state',
                'destination.country as destination_country',
                'destination.latitude as destination_latitude',
                'destination.longitude as destination_longitude'
            )
            ->orderBy('legs.sequence')
            ->get();

        $locations = DB::table('locations')
            ->orderBy('name')
            ->get();

        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('journeys.index', compact(
            'shipment',
            'legs',
            'locations',
            'carriers'
        ));
    }

    /**
     * Menyimpan tahapan perjalanan baru.
     */
    public function store(Request $request, Shipment $shipment)
    {
        $data = $this->validateLeg($request, $shipment);

        $data['shipment_id'] = $shipment->id;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('shipment_legs')->insert($data);

        return redirect()
            ->route('shipments.journey.index', $shipment)
            ->with('success', 'Journey stage successfully added.');
    }

    /**
     * Menampilkan form edit tahapan perjalanan.
     */
    public function edit(Shipment $shipment, $leg)
    {
        $leg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('id', $leg)
            ->first();

        abort_if(!$leg, 404);

        $locations = DB::table('locations')
            ->orderBy('name')
            ->get();

        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $editing = true;

        return view('journeys.edit', compact(
            'shipment',
            'leg',
            'locations',
            'carriers',
            'editing'
        ));
    }

    /**
     * Memperbarui tahapan perjalanan.
     */
    public function update(Request $request, Shipment $shipment, $leg)
    {
        $existingLeg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('id', $leg)
            ->first();

        abort_if(!$existingLeg, 404);

        $data = $this->validateLeg(
            $request,
            $shipment,
            $existingLeg->id
        );

        $data['updated_at'] = now();

        DB::table('shipment_legs')
            ->where('id', $existingLeg->id)
            ->where('shipment_id', $shipment->id)
            ->update($data);

        return redirect()
            ->route('shipments.journey.index', $shipment)
            ->with('success', 'Journey stage successfully updated.');
    }

    /**
     * Menghapus tahapan perjalanan.
     */
    public function destroy(Shipment $shipment, $leg)
    {
        $existingLeg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('id', $leg)
            ->first();

        abort_if(!$existingLeg, 404);

        DB::table('shipment_legs')
            ->where('id', $existingLeg->id)
            ->where('shipment_id', $shipment->id)
            ->delete();

        return redirect()
            ->route('shipments.journey.index', $shipment)
            ->with('success', 'Journey stage successfully deleted.');
    }

    /**
     * Validasi data tahapan perjalanan.
     */
    private function validateLeg(
        Request $request,
        Shipment $shipment,
        ?int $legId = null
    ): array {
        return $request->validate([
            'sequence' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('shipment_legs', 'sequence')
                    ->where('shipment_id', $shipment->id)
                    ->ignore($legId),
            ],

            'transport_mode' => [
                'required',
                Rule::in(['land', 'sea', 'air']),
            ],

            'carrier_id' => [
                'nullable',
                'exists:carriers,id',
            ],

            'origin_location_id' => [
                'required',
                'exists:locations,id',
            ],

            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],

            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'in_transit',
                    'completed',
                    'delayed',
                ]),
            ],

            'scheduled_departure_at' => [
                'nullable',
                'date',
            ],

            'actual_departure_at' => [
                'nullable',
                'date',
            ],

            'scheduled_arrival_at' => [
                'nullable',
                'date',
                'after_or_equal:scheduled_departure_at',
            ],

            'actual_arrival_at' => [
                'nullable',
                'date',
                'after_or_equal:actual_departure_at',
            ],
        ]);
    }
}
