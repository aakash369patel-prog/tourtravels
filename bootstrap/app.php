<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'customer' => \App\Http\Middleware\EnsureCustomer::class,
            'guest.customer' => \App\Http\Middleware\RedirectIfAdminAuth::class,
            'customer.accounts' => \App\Http\Middleware\EnsureCustomerAccountsEnabled::class,
            'agent.portal' => \App\Http\Middleware\EnsureAgentPortalEnabled::class,
            'agent' => \App\Http\Middleware\EnsureAgent::class,
            'guest.agent' => \App\Http\Middleware\RedirectIfAgentGuest::class,
            'transfers' => \App\Http\Middleware\EnsureTransfersEnabled::class,
            'trip.wizard' => \App\Http\Middleware\EnsureTripWizardEnabled::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
