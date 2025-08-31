<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // თუ ავტორიზებულია და როლი admin-ია → გავუშვათ
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // სხვა შემთხვევაში → აკრძალვა
        abort(403, 'Access denied. Admins only.');
    }
}
