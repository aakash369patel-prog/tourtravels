<?php

namespace App\Http\Middleware;

use App\Support\AgentPortalSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgentPortalEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! AgentPortalSettings::enabled()) {
            abort(404);
        }

        return $next($request);
    }
}