<?php

namespace App\Services;

use App\Models\User;
use App\Services\TokenService;


class LogoutService
{

    private $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    public function logoutUser(){

        
        return response()->json([
            'msg' => 'Logout completed successfully'
        ])->withCookie($this->tokenService->clearTokenCookie());
    }
}

