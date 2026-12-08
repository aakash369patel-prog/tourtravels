<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login', ['redirect' => $request->fullUrl()]));
        }

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Please use a customer account for payments.');
        }

        if ($user->is_agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Please use the agent portal for B2B bookings.');
        }

        return $next($request);
    }
}