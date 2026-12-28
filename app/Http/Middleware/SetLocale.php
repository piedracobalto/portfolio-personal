<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * El español va sin prefijo y el inglés bajo /en.
     */
    public function handle(Request $request, Closure $next): Response
    {
        App::setLocale($request->segment(1) === 'en' ? 'en' : 'es');

        return $next($request);
    }
}
