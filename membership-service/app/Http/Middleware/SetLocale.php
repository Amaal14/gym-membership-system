<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

// uses the language that the user chose (saved in the session)
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        App::setLocale(session('locale', config('app.locale')));

        return $next($request);
    }
}
