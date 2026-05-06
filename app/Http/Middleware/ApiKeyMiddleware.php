<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = config('referral.api_key');

        if (! $apiKey) {
            return response()->json(['message' => 'API key not configured.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $provided = $request->bearerToken() ?? $request->header('X-API-Key');

        if (! $provided || ! hash_equals($apiKey, $provided)) {
            return response()->json(['message' => 'Unauthorized. Invalid or missing API key.'], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
