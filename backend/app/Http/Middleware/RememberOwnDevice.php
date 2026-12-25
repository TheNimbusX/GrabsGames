<?php

namespace App\Http\Middleware;

use App\Support\OwnDevices;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Runs for signed-in admins only (see AdminPanelProvider). */
class RememberOwnDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        OwnDevices::rememberNetwork($request);
        $response = $next($request);
        $response->headers->setCookie(OwnDevices::cookie());

        return $response;
    }
}
