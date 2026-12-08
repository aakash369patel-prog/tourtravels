<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('agent.login'));
        }

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Use admin panel for staff.');
        }

        if (! $user->is_agent || ! $user->agent_is_active) {
            return redirect()->route('home')->with('error', 'Agent access is not enabled for this account.');
        }

        return $next($request);
    }
}