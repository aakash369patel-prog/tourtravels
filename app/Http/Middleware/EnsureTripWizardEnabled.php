<?php

namespace App\Http\Middleware;

use App\Support\TripWizardSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTripWizardEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! TripWizardSettings::enabled()) {
            abort(404);
        }

        return $next($request);
    }
}