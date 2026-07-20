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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check())
            {
            if(Auth::user()->role == 0)
            {
                return $next($request);
            }
            else
            {
                Auth::logout();
                return redirect('/')->with('error', 'You do not have admin access.');
            }
        }
        else
        {
            Auth::logout();
            return redirect('/login')->with('error', 'Please login to access this page.');
        }
    }
}
