<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JWTMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // ❗ jika TIDAK ada token
        if (!$request->hasHeader('Authorization')) {
            return response()->json([
                'error' => 'Token not provided'
            ], 401);
        }

        try {
            JWTAuth::parseToken()->authenticate();
        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Token not valid'
            ], 401);
        }

        return $next($request);
    }
}
