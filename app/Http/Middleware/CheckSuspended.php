<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->status === 'suspended') {
            return redirect()->route('login')->with('error', 'Your account has been suspended. Please contact support at 0762910601 for assistance.');
        }

        return $next($request);
    }
}