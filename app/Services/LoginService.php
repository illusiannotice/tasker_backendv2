<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\TokenService;



class LoginService
{
    private $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService; 
    }

    public function loginUser(array $credentials)
    {
        $user = User::where('email', $credentials['email'])->first();
        if($user && Hash::make($credentials['password']) == $user->password)
        {
            $tokenCookie = $this->tokenService->createTokenCookie($user);
            return response()->json([
                'user' => $user,
                'msg' => "Logged in successfully"
            ])->withCookie($tokenCookie);
        }
        return response()->json([
            'msg' => "Failed to Log in. Invalid Credentials"
        ]);
    }
}
