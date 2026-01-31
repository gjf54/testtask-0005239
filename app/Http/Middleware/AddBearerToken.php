<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddBearerToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        if($request->bearerToken()) return $next($request);

        $authCookieName = env('AUTH_COOKIE_NAME');

        if($request->hasCookie($authCookieName)) {
            $token = $request->cookie($authCookieName);

            $request->headers->add([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ]);
        };

        return $next($request);
    }
}
