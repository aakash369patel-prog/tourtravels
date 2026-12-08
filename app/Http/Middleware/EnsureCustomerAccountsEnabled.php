<?php

namespace App\Http\Middleware;

use App\Support\CustomerAccountSettings;
use App\Support\PaymentSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerAccountsEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! CustomerAccountSettings::enabled() && ! PaymentSettings::isOperational()) {
            abort(404);
        }

        return $next($request);
    }
}