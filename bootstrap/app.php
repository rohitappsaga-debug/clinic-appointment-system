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
        $middleware->web(append: [
            \App\Http\Middleware\IdentifyTenant::class,
        ]);
        
        $middleware->redirectGuestsTo('/login');
        
        $middleware->redirectUsersTo(fn (\Illuminate\Http\Request $request) => match ($request->user()?->role) {
            'super_admin' => '/admin/dashboard',
            'clinic_admin' => '/clinic/dashboard',
            'doctor' => '/doctor/dashboard',
            'receptionist' => '/staff/dashboard',
            'patient' => '/app/dashboard',
            default => '/',
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
