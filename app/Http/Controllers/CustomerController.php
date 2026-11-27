<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('country', 'like', "%{$search}%");
                });
            })
            ->withCount(['shipmentsSent', 'shipmentsReceived'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact(
            'customers',
            'search'
        ));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        Customer::create($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer successfully added.');
    }

    public function show(Customer $customer)
    {
        $shipments = DB::table('shipments')
            ->where(function ($query) use ($customer) {
                $query->where('sender_id', $customer->id)
                    ->orWhere('recipient_id', $customer->id);
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('customers.show', compact(
            'customer',
            'shipments'
        ));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($customer->id),
            ],
            'phone' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        $customer->update($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer successfully updated.');
    }

    public function destroy(Customer $customer)
    {
        $isUsed = DB::table('shipments')
            ->where('sender_id', $customer->id)
            ->orWhere('recipient_id', $customer->id)
            ->exists();

        if ($isUsed) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'This customer cannot be deleted because it is linked to shipment records.');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer successfully deleted.');
    }
}
