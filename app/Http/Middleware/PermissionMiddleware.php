<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Non authentifié.',
                'error' => 'Authentication required'
            ], 401);
        }

        if (!in_array($permission, $user->getPermissions())) {
            return response()->json([
                'message' => 'Accès non autorisé.',
                'error' => 'Insufficient permissions',
                'required_permission' => $permission,
                'user_permissions' => $user->getPermissions()
            ], 403);
        }

        return $next($request);
    }
}
