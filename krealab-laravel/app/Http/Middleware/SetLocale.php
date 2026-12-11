<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next, ?string $locale = null): Response
    {
        $locale = $locale ?? $request->route('locale') ?? config('app.locale', 'es');

        if (! in_array($locale, config('krealab.locales'), true)) {
            abort(404);
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
