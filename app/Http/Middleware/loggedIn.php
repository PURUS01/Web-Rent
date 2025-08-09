<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Session;

class loggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Session::has('loginId') && (url('user/Login')==$request->url() || url('user/Register')==$request->url())){
            return back();
        }
        elseif(Session::has('adminId') && (url('user/Login')==$request->url() || url('user/Register')==$request->url())){
            return back();
        }

        return $next($request);
    }
}
