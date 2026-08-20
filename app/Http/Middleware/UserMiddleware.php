<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if(!Auth::check()) {
        return to_route("login");
    }


    $role = Auth::user()->role;


    if($role !== "ADMIN" && $role !== "USER") {
        return to_route("login");
    }
        return $next($request);
    }
}
