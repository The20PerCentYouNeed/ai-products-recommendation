<?php

namespace App\Http\Middleware;

use Closure;

class Subscribed
{
    public function handle($request, Closure $next)
    {
        if (!$request->user()?->subscribed('default')) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
