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
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'checkForDivision' => \App\Http\Middleware\CheckForDivision::class,
            'redirectToFrontLogin' => \App\Http\Middleware\RedirectToFrontLogin::class,
            'redirectToAdminLogin' => \App\Http\Middleware\RedirectToAdminLogin::class,
            'redirectToSuperAdminLogin' => \App\Http\Middleware\RedirectToSuperAdminLogin::class,
            'kyc' => \App\Http\Middleware\KYC::class,
        ]);
       
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        $exceptions->renderable(function (\Exception $e) {
            if ($e->getPrevious() instanceof \Illuminate\Session\TokenMismatchException) {
                return redirect()->route('login');
            };
        });
        
    })->create();
