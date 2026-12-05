<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    private function customerUsername(int $customerId): string
    {
        $base = 'customer' . str_pad(
            (string) $customerId,
            3,
            '0',
            STR_PAD_LEFT
        );

        $username = $base;
        $number = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . '-' . $number;
            $number++;
        }

        return $username;
    }

    private function customerAccountEmail(int $customerId): string
    {
        $base = 'customer' . $customerId . '@cargotrace.local';
        $email = $base;
        $number = 1;

        while (User::where('email', $email)->exists()) {
            $email = 'customer' . $customerId . '-' . $number . '@cargotrace.local';
            $number++;
        }

        return $email;
    }

    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $customers = Customer::query()
            ->with('user')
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

        return view('customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:customers,email',
            ],
            'phone' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        $credentials = DB::transaction(function () use ($data) {
            $role = Role::where('name', 'customer')->firstOrFail();

            $customer = Customer::create($data);

            $username = $this->customerUsername($customer->id);
            $temporaryPassword = Str::random(14);

            $user = User::create([
                'name' => $customer->name,
                'username' => $username,
                'email' => $this->customerAccountEmail($customer->id),
                'password' => $temporaryPassword,
                'role_id' => $role->id,
            ]);

            $customer->user()->associate($user);
            $customer->save();

            return [
                'name' => $customer->name,
                'username' => $username,
                'password' => $temporaryPassword,
            ];
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer dan akun login berhasil dibuat.')
            ->with('newCustomerCredentials', $credentials);
    }

    public function show(Customer $customer)
    {
        $customer->load('user');

        $shipments = DB::table('shipments')
            ->where(function ($query) use ($customer) {
                $query->where('sender_id', $customer->id)
                    ->orWhere('recipient_id', $customer->id);
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('customers.show', compact('customer', 'shipments'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('user');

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
            'username' => [
                $customer->user ? 'required' : 'nullable',
                'string',
                'max:255',
                $customer->user
                    ? Rule::unique('users', 'username')->ignore($customer->user->id)
                    : 'nullable',
            ],
        ]);

        DB::transaction(function () use ($customer, $data) {
            $customer->update([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'company' => $data['company'] ?? null,
                'address' => $data['address'] ?? null,
                'country' => $data['country'],
            ]);

            if ($customer->user) {
                $customer->user->update([
                    'name' => $customer->name,
                    'username' => $data['username'],
                ]);
            }
        });

        return redirect()
            ->route('customers.edit', $customer)
            ->with('success', 'Data Customer dan akun login berhasil diperbarui.');
    }

    public function resetPassword(Customer $customer)
    {
        $customer->load('user');

        if (!$customer->user) {
            return redirect()
                ->route('customers.edit', $customer)
                ->with('error', 'Customer ini belum memiliki akun login.');
        }

        $newPassword = Str::random(14);

        $customer->user->update([
            'password' => $newPassword,
        ]);

        return redirect()
            ->route('customers.edit', $customer)
            ->with('success', 'Password akun Customer berhasil direset.')
            ->with('newCustomerPassword', $newPassword);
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
                ->with(
                    'error',
                    'Customer tidak dapat dihapus karena masih terhubung dengan data shipment.'
                );
        }

        DB::transaction(function () use ($customer) {
            if ($customer->user) {
                $customer->user->delete();
            }

            $customer->delete();
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer dan akun loginnya berhasil dihapus.');
    }
}