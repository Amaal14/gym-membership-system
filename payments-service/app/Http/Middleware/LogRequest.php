<?php

namespace App\Http\Middleware;

use App\Models\RequestLog;
use Closure;
use Illuminate\Http\Request;

// saves who called this service (the IP of the other laptop), what it asked for and the answer code
class LogRequest
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        RequestLog::create([
            'ip' => $request->ip(),
            'method' => $request->method(),
            'path' => '/'.$request->path(),
            'status' => $response->getStatusCode(),
        ]);

        return $response;
    }
}
