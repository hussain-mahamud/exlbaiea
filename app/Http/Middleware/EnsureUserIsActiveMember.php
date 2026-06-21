<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActiveMember
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->canLogin()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Your account is not active.');
        }

        return $next($request);
    }
}
