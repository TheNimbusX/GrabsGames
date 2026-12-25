<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\OwnDevices;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Opened once on a phone or a teammate's computer: the statistics stop counting that browser. */
class OwnDeviceController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $own = ! $request->boolean('undo');
        if (! $own) {
            OwnDevices::forgetNetwork($request);
        }

        return response()
            ->view('own-device', ['own' => $own])
            ->withCookie(OwnDevices::cookie($own))
            ->header('X-Robots-Tag', 'noindex')
            ->header('Cache-Control', 'no-store');
    }
}
