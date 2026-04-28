<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $moduleSlug)
    {
        $user = $request->user();

        if (!$user || !$user->hasModule($moduleSlug)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
