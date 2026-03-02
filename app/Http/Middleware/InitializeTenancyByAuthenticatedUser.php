<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenancyByAuthenticatedUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->tenant_id) {
                // Initialize tenancy using the package's helper
                tenancy()->initialize($user->tenant_id);
            }
        }

        return $next($request);
    }
}
