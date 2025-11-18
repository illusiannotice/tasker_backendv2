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

    public function logoutUser(User $user){

        if ($user ||  preg_match("/^[a-zA-Z0-9._%+-]+@tasker\.com$/", $user->email)) {
            $user->is_admin = false;
            $user->save();
        }
        return response()->json([
            'msg' => 'Logout completed successfully'
        ])->withCookie($this->tokenService->clearTokenCookie());
    }
}

