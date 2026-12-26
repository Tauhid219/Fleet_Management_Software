<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Env;

// putenv() is shared by all threads of a process. Under Apache on Windows, requests
// at the same moment would lose each other's .env values.
Env::disablePutenv();

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureUserIsAdmin::class]);
        // Check the role before looking records up, so that others cannot probe ids.
        $middleware->prependToPriorityList(SubstituteBindings::class, EnsureUserIsAdmin::class);
        // An API has no login page to redirect to; guests get a 401.
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        // Foreign keys protect records that others refer to, such as a vehicle with bookings.
        $exceptions->render(function (QueryException $e, Request $request) {
            if ($request->isMethod('DELETE') && $e->getCode() === '23000') {
                return response()->json(['message' => 'This record is in use and cannot be deleted.'], 409);
            }
        });
    })->create();
