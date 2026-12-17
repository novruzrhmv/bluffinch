<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale(
            $request->session()->get('locale')
                ?? $request->getPreferredLanguage(array_keys(config('app.locales')))
        );

        return $next($request);
    }
}
