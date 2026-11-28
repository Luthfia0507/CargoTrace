<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (!$plainToken) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Bearer token is required.',
            ], 401);
        }

        $tokenHash = hash('sha256', $plainToken);

        $token = DB::table('api_tokens')
            ->where('token_hash', $tokenHash)
            ->first();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API token.',
            ], 401);
        }

        // Check token expiration.
        if (
            !empty($token->expires_at) &&
            now()->greaterThan($token->expires_at)
        ) {
            DB::table('api_tokens')
                ->where('id', $token->id)
                ->delete();

            return response()->json([
                'success' => false,
                'message' => 'API token has expired.',
            ], 401);
        }

        $user = User::find($token->user_id);

        if (!$user) {
            DB::table('api_tokens')
                ->where('id', $token->id)
                ->delete();

            return response()->json([
                'success' => false,
                'message' => 'User account not found.',
            ], 401);
        }

        // Update last activity when the column exists.
        if (DB::getSchemaBuilder()->hasColumn('api_tokens', 'last_used_at')) {
            DB::table('api_tokens')
                ->where('id', $token->id)
                ->update([
                    'last_used_at' => now(),
                ]);
        }

        $request->attributes->set('api_user', $user);
        $request->attributes->set('api_token_id', $token->id);

        return $next($request);
    }
}
