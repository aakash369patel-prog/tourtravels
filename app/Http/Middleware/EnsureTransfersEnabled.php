<?php

namespace App\Http\Middleware;

use App\Support\TransferSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTransfersEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! TransferSettings::enabled()) {
            abort(404);
        }

        return $next($request);
    }
}