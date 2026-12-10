<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RejectHoneypot;
use App\Support\Site;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
        then: function () {
            Route::middleware('api')
                ->name('api.')
                ->prefix('api/v1')
                ->group(base_path('routes/api_v1.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->redirectGuestsTo(function (Request $request) {
            // When accessing admin area, go to admin login
            if ($request->is('admin*') || $request->routeIs('admin.*') || $request->routeIs('admin-login')) {
                return route('admin-login');
            }

            // Otherwise go to user login
            return route('login');
        });

        // $middleware->redirectUsersTo(function (Request $request) {
        //     /**
        //      * IMPORTANT:
        //      * If the request is for admin pages/login, do NOT redirect just because web user is logged in.
        //      * Only redirect if admin guard is already logged in.
        //      */
        //     if ($request->is('admin*') || $request->routeIs('admin.*') || $request->routeIs('admin-login')) {
        //         return auth()->guard('admin')->check()
        //             ? route('super_admin.dashboard')
        //             : null; // allow admin login even when web user is logged in
        //     }

        //     // For normal (web) guest pages, redirect logged-in web users
        //     $user = auth()->guard('web')->user();
        //     if (! $user) return route('login');

        //     if ($user->hasRole('practice')) return route('directory');
        //     if ($user->hasRole('specialist')) return route('discoverjob');

        //     return route('discoverjob'); // fallback for web users
        // });

        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ])->alias([
            'precognitive' => HandlePrecognitiveRequests::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'honeypot' => RejectHoneypot::class,
        ]);

        $middleware->statefulApi();
        $middleware->group('api', [
            StartSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->reportable(static function (Throwable $e) {
            if (app()->bound('honeybadger')) {
                app('honeybadger')->notify($e, app('request'));
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 404,
                    'message' => 'The resource cannot be found.',
                ]);
            }

            // Storefront 404 page. Admin, JSON and non-GET requests keep Laravel's default.
            if ($request->is('admin', 'admin/*') || $request->expectsJson() || ! $request->isMethod('GET')) {
                return null;
            }

            return Inertia::render('Frontend/NotFoundPage', ['content' => Site::page('not_found')])
                ->toResponse($request)
                ->setStatusCode(404);
        });

        // Storefront forms are rate limited (throttle:storefront-forms): tell the visitor
        // in a toast instead of showing an error page. Admin, API and JSON keep the default 429.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if ($request->is('admin', 'admin/*', 'api/*') || $request->expectsJson()) {
                return null;
            }

            return back()->with('error', 'Too many tries in a short time. Please wait a minute and try again.');
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Unauthenticated.',
                ]);
            }
        });

    })->create();
