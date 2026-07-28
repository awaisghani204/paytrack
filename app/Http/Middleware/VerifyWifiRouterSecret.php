<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWifiRouterSecret
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedSecret = config('services.wifi.router_secret', 'company_wifi_secret_key_2026');

        $providedSecret = $request->header('X-Wifi-Secret')
            ?? $request->header('X-Router-Secret')
            ?? $request->bearerToken()
            ?? $request->input('secret')
            ?? $request->input('router_secret');

        if (!$providedSecret || !hash_equals((string) $expectedSecret, (string) $providedSecret)) {
            return response()->json([
                'code' => 0,
                'status' => 'error',
                'message' => 'Unauthorized router request. Invalid or missing secret key.',
            ], 401);
        }

        return $next($request);
    }
}
