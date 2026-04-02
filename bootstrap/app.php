<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Illuminate\Database\QueryException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
        ]);
        
        // Configuration pour API - désactiver la redirection vers login
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                if ($e instanceof NotFoundHttpException) {
                    // Vérifier si c'est un ModelNotFoundException
                    if ($e->getPrevious() instanceof ModelNotFoundException) {
                        return response()->json([
                            'message' => 'Ressource non trouvée.',
                            'error' => config('app.debug') ? $e->getMessage() : null
                        ], 404);
                    }
                    
                    return response()->json([
                        'message' => 'Endpoint non trouvé.',
                        'error' => config('app.debug') ? $e->getMessage() : null
                    ], 404);
                }
                
                if ($e instanceof ValidationException) {
                    return response()->json([
                        'message' => 'Erreur de validation.',
                        'errors' => $e->errors()
                    ], 422);
                }
                
                if ($e instanceof AuthenticationException) {
                    return response()->json([
                        'message' => 'Non authentifié.',
                        'error' => config('app.debug') ? $e->getMessage() : null
                    ], 401);
                }
                
                if ($e instanceof AuthorizationException) {
                    return response()->json([
                        'message' => 'Non autorisé.',
                        'error' => config('app.debug') ? $e->getMessage() : null
                    ], 403);
                }
                
                if ($e instanceof MethodNotAllowedHttpException) {
                    return response()->json([
                        'message' => 'Méthode HTTP non autorisée.',
                        'error' => config('app.debug') ? $e->getMessage() : null
                    ], 405);
                }
                
                if ($e instanceof QueryException) {
                    return response()->json([
                        'message' => 'Erreur de base de données.',
                        'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne du serveur'
                    ], 500);
                }
                
                return response()->json([
                    'message' => 'Erreur interne du serveur.',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }
        });
    })->create();
