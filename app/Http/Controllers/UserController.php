<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'customer']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role_id', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $roles = Role::orderBy('id')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('id')->get();

        $customers = Customer::whereNull('user_id')
            ->orderBy('name')
            ->get();

        return view('users.create', compact('roles', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($request->role_id);

        // Lanjutkan kode pembuatan akun Customer dan Admin/Operator
        // seperti pada kode UserController di atas.

        if (strtolower($role->name) === 'customer') {
            $validated = $request->validate([
                'role_id' => ['required', 'exists:roles,id'],
                'customer_id' => ['required', 'exists:customers,id'],
            ]);

            $credentials = DB::transaction(function () use ($validated, $role) {
                $customer = Customer::whereKey($validated['customer_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($customer->user_id) {
                    abort(
                        422,
                        'Customer ini sudah memiliki akun login.'
                    );
                }

                $baseUsername = 'customer' . str_pad(
                    $customer->id,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $username = $baseUsername;

                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . '-' . Str::lower(Str::random(4));
                }

                $email = 'customer' . $customer->id . '@cargotrace.local';

                while (User::where('email', $email)->exists()) {
                    $email = 'customer' . $customer->id . '-'
                        . Str::lower(Str::random(5))
                        . '@cargotrace.local';
                }

                $password = Str::random(12);

                $user = User::create([
                    'name' => $customer->name,
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'role_id' => $role->id,
                ]);

                $customer->user()->associate($user);
                $customer->save();

                return [
                    'name' => $customer->name,
                    'username' => $username,
                    'password' => $password,
                ];
            });

            return redirect()
                ->route('users.index')
                ->with('success', 'Akun Customer berhasil dibuat.')
                ->with('newCredentials', $credentials);
        }

        /*
        |--------------------------------------------------------------------------
        | PEMBUATAN AKUN ADMIN / OPERATOR
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'username' => [
                'nullable',
                'string',
                'max:100',
                'unique:users,username',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'] ?: null,
            'password' => $validated['password'],
            'role_id' => $validated['role_id'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User account created successfully.');
    }

    public function edit(User $user)
    {
        $user->load(['role', 'customer']);

        $roles = Role::orderBy('id')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();
        $isCustomerAccount = strtolower($user->role?->name ?? '') === 'customer';

        /*
        |--------------------------------------------------------------------------
        | EDIT AKUN CUSTOMER
        |--------------------------------------------------------------------------
        */

        if ($isCustomerAccount) {
            $validated = $request->validate([
                'username' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('users', 'username')->ignore($user->id),
                ],
                'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            ]);

            $user->username = $validated['username'];

            if (!empty($validated['password'])) {
                $user->password = $validated['password'];
            }

            $user->save();

            return redirect()
                ->route('users.index')
                ->with('success', 'Akun Customer berhasil diperbarui.');
        }

        /*
        |--------------------------------------------------------------------------
        | EDIT AKUN ADMIN / OPERATOR
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'username' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        if ($currentUser->id === $user->id) {
            $validated['role_id'] = $user->role_id;
        }

        if (
            $user->role?->name === 'admin'
            && (int) $validated['role_id'] !== (int) $user->role_id
        ) {
            $adminCount = User::whereHas('role', function ($query) {
                $query->where('name', 'admin');
            })->count();

            if ($adminCount <= 1) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'role_id' => 'Administrator terakhir tidak boleh diturunkan rolenya.',
                    ]);
            }
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['username'] = $validated['username'] ?: null;

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User account updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with(
                'error',
                'You cannot delete your own account.'
            );
        }

        if ($user->role?->name === 'admin') {
            $adminCount = User::whereHas('role', function ($query) {
                $query->where('name', 'admin');
            })->count();

            if ($adminCount <= 1) {
                return back()->with(
                    'error',
                    'The last administrator account cannot be deleted.'
                );
            }
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User account deleted successfully.');
    }
}
