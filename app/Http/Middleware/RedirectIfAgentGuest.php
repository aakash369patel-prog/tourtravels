<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAgentGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->is_agent && $user->agent_is_active) {
            return redirect()->route('agent.dashboard');
        }

        return $next($request);
    }
}