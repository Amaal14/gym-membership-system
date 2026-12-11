<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

// the Membership service sends the language of the user (en or ar) in the Accept-Language header,
// so the error messages of this API come back in the same language
class SetLocaleFromHeader
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('Accept-Language') == 'ar') {
            App::setLocale('ar');
        }

        return $next($request);
    }
}
