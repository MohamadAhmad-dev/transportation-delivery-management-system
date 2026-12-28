<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        // Allows Laravel to handle stateful requests from our React SPA using session cookies for authentication.
        
        //A stateful request is when a server remembers who you are and what you did earlier so it can handle what you ask for next.
        //SPA stands for Single-Page Application

        //Session Cookies: A tiny invisible file saved in your browser. When you log in, Laravel hands your browser this cookie like a club wristband.
        //Every time React asks Laravel for private data, your browser flashes that wristband so Laravel knows it’s really you.
        })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
