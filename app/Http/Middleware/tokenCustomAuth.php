<?php

namespace App\Http\Middleware;

use App\Services\TokenService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class tokenCustomAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    protected $tokenService;
    public function __construct(TokenService $token_service)
    {
        $this->tokenService = $token_service;
    }
    public function handle(Request $request, Closure $next)
    {

        $token = $request->cookie('auth_token');
        if (Auth::check()){
            return $next($request);
        }
        if(!$token){
            $response = $next($request);
            return $response->withCookie($this->tokenService->clearTokenCookie());
        }
        $user = $this->tokenService->validateToken($token);
        if ($user){
            Auth::login($user);
            return $next($request);
        }else{
            $response = $next($request);
            return $response->withCookie($this->tokenService->clearTokenCookie());
        }
        return $next($request);
    }
}
