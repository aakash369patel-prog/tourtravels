<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        if ($user?->is_agent && $user->agent_is_active) {
            return redirect()->route('agent.dashboard');
        }

        return $next($request);
    }
}