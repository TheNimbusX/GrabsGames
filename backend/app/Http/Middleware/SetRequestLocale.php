<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetRequestLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('locale') ?? $request->input('locale') ?? $request->getPreferredLanguage(Locale::all());
        app()->setLocale(Locale::normalize($locale));

        return $next($request);
    }
}
