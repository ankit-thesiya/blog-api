<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;

class ApiResponseMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Only wrap JSON responses
        if ($response instanceof JsonResponse) {
            return response()->json([
                'status' => $response->status(),
                'data' => $response->getData(),
            ]);
        }

        return $response;
    }
}