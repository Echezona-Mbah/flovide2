<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateAccountSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $account = $request->user();

        if (!$account) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
                'code' => 'UNAUTHENTICATED',
                'data' => null,
            ], 401);
        }

        $token = $account->currentAccessToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Your session is no longer valid. Please log in again.',
                'code' => 'SESSION_EXPIRED',
                'data' => null,
            ], 401);
        }

        $sessionAbility = collect($token->abilities ?? [])
            ->first(fn ($ability) => str_starts_with($ability, 'session:'));

        if (!$sessionAbility) {
            return response()->json([
                'success' => false,
                'message' => 'Your session is no longer valid. Please log in again.',
                'code' => 'SESSION_EXPIRED',
                'data' => null,
            ], 401);
        }

        $tokenSessionId = substr($sessionAbility, strlen('session:'));

        if (
            !$account->active_session_id ||
            !hash_equals(
                (string) $account->active_session_id,
                (string) $tokenSessionId
            )
        ) {
            $token->delete();

            return response()->json([
                'success' => false,
                'message' => 'Your account was signed in on another device. Please log in again.',
                'code' => 'SESSION_EXPIRED',
                'data' => null,
            ], 401);
        }

        return $next($request);
    }
}
