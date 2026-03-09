<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtMiddleware
{
    public function handle($request, Closure $next) {
        try {
            $u = JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException) return response()->json(['success' => false, 'message' => 'Token Invalid'], 401);
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException) return response()->json(['success' => false, 'message' => 'Token Expired'], 401);
            return response()->json(['success' => false, 'message' => 'Token not found'], 401);
        }
        return $next($request);
    }
}
