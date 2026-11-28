<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new customer account.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $userColumns = Schema::getColumnListing('users');

        $result = DB::transaction(function () use ($validated, $userColumns) {

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ];

            if (in_array('created_at', $userColumns)) {
                $data['created_at'] = now();
            }

            if (in_array('updated_at', $userColumns)) {
                $data['updated_at'] = now();
            }

            // Assign customer role when role_id is available.
            if (in_array('role_id', $userColumns)) {

                if (!Schema::hasTable('roles')) {
                    abort(500, 'Roles table is not configured.');
                }

                $customerRole = DB::table('roles')
                    ->where('name', 'customer')
                    ->value('id');

                if (!$customerRole) {
                    abort(500, 'Customer role is not configured.');
                }

                $data['role_id'] = $customerRole;
            }

            $userId = DB::table('users')->insertGetId($data);

            // Create customer profile when supported by the schema.
            if (
                Schema::hasTable('customers') &&
                Schema::hasColumn('customers', 'user_id')
            ) {
                $customerColumns = Schema::getColumnListing('customers');

                $customerData = [
                    'user_id' => $userId,
                ];

                if (in_array('name', $customerColumns)) {
                    $customerData['name'] = $validated['name'];
                }

                if (in_array('email', $customerColumns)) {
                    $customerData['email'] = $validated['email'];
                }

                if (in_array('created_at', $customerColumns)) {
                    $customerData['created_at'] = now();
                }

                if (in_array('updated_at', $customerColumns)) {
                    $customerData['updated_at'] = now();
                }

                DB::table('customers')->insert($customerData);
            }

            $plainToken = Str::random(80);

            DB::table('api_tokens')->insert([
                'user_id' => $userId,
                'name' => 'CargoTrace API',
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'user' => User::findOrFail($userId),
                'token' => $plainToken,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Registration successful.',
            'data' => [
                'user' => $this->safeUserData($result['user']),
                'token' => $result['token'],
                'token_type' => 'Bearer',
                'expires_in' => '7 days',
            ],
        ], 201);
    }

    /**
     * Login and issue an API token.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (
            !$user ||
            !Hash::check($validated['password'], $user->password)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        $plainToken = Str::random(80);

        DB::table('api_tokens')->insert([
            'user_id' => $user->id,
            'name' => 'CargoTrace API',
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(7),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => [
                'user' => $this->safeUserData($user),
                'token' => $plainToken,
                'token_type' => 'Bearer',
                'expires_in' => '7 days',
            ],
        ], 200);
    }

    /**
     * Return the authenticated API user.
     */
    public function user(Request $request)
    {
        $user = $request->attributes->get('api_user');

        return response()->json([
            'success' => true,
            'data' => $this->safeUserData($user),
        ]);
    }

    /**
     * Revoke the current API token.
     */
    public function logout(Request $request)
    {
        $tokenId = $request->attributes->get('api_token_id');

        DB::table('api_tokens')
            ->where('id', $tokenId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful.',
        ]);
    }

    /**
     * Return only safe user information.
     */
    private function safeUserData(?User $user): ?array
    {
        if (!$user) {
            return null;
        }

        return $user->only([
            'id',
            'name',
            'email',
            'created_at',
            'updated_at',
        ]);
    }
}
