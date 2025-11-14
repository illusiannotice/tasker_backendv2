<?php

namespace App\Http\Middleware;

use App\Services\TokenService;
use Closure;
use Illuminate\Http\Request;
use App\Models\User;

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

        if ($token = $request->cookie('auth_token')) {
            if ($user = $this->tokenService->validateToken($token)) {
                auth()->setUser($user);
                return $next($request);
            }
        }
    
        return response()->json(['message' => 'Unauthenticated'], 401);
    }
}
