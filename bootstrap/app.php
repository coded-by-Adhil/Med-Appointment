<?php

use App\Http\Middleware\EnsureAdminIsAuthenticated;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'admin' => EnsureAdminIsAuthenticated::class,
        ]);

        // Logged-in users who open /login or /register go to their own dashboard.
        $middleware->redirectUsersTo(fn (Request $request) => route($request->user()->dashboardRoute()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Card details are never written to the session when a form is sent back.
        $exceptions->dontFlash(['card_number', 'expiry', 'cvv']);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Doctor and patient pages: when a form's files are larger than the server accepts (post_max_size
        // in php.ini), go back to the same page with a message instead of an error page.
        // This happens before the session starts, so the message is asked for in the URL
        // (?upload=too-large) and shown by the doctor and patient layouts.
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->expectsJson() || ! $request->is('doctor/*', 'patient/*') || ! $request->isMethod('post')) {
                return null;
            }

            return redirect()->to($request->url().'?upload=too-large');
        });
    })->create();
