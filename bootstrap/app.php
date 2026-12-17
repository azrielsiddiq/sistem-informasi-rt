<?php

use App\Http\Middleware\RoleMiddleware;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();
            if ($user && in_array($user->role, User::ROLES, true)) {
                return route($user->role . '.dashboard');
            }

            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, \Throwable $e, Request $request) {
            if ($response->getStatusCode() === 419 && ! $request->expectsJson()) {
                if ($request->is('logout')) {
                    return redirect()->route('login');
                }

                if ($request->is('login')) {
                    return redirect()
                        ->route('login')
                        ->withInput($request->except('password', '_token'))
                        ->withErrors(['email' => 'Sesi halaman telah berakhir, silakan masuk kembali.']);
                }

                return back()
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->withErrors(['csrf' => 'Sesi halaman telah berakhir, silakan kirim ulang formulir.']);
            }

            return $response;
        });
    })->create();