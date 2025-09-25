<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Exception;
use Illuminate\Support\Facades\Auth;

class AuthenticateJWT
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->cookie('jwt_token');
        if (!$token) {
            return redirect('/login')->with('error', 'No token provided');
        }

        // Set the token as Bearer header for JWTAuth to parse
        $request->headers->set('Authorization', 'Bearer ' . $token);

        try {
            if (!$user = JWTAuth::parseToken()->authenticate()) {
                return redirect('/login')->with('error', 'Unauthorized');
            }
            // Set user in Auth facade
            Auth::login($user);
        } catch (Exception $e) {
            if ($e instanceof TokenInvalidException) {
                return redirect('/login')->with('error', 'Token is Invalid');
            } elseif ($e instanceof TokenExpiredException) {
                return redirect('/login')->with('error', 'Token is Expired');
            } else {
                return redirect('/login')->with('error', 'Authorization Token not found');
            }
        }

        return $next($request);
    }
}