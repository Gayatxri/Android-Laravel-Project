<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyMonitorKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = (string) config('monitor.api_key', '');
        $providedKey = (string) $request->header('X-API-KEY', '');

        if ($expectedKey === '' || $providedKey === '' || !hash_equals($expectedKey, $providedKey)) {
            return response()->json([
                'message' => 'Unauthorized: invalid or missing X-API-KEY.',
            ], 401);
        }

        return $next($request);
    }
}
