<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Other services or apps must send the shared key
// to read member data from this service.
class CheckServiceKey
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('X-Service-Key') !== config('services.key')) {
            return response()->json(['message' => 'Wrong service key'], 401);
        }

        return $next($request);
    }
}
