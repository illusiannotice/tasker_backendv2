<?php

namespace App\Services;


use App\Models\User;
use App\Services\TokenService;


class RegisterService
{

    protected $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }
    
    public function createUser(array $credentials)
    {
        if(User::where('email', $credentials['email'])->first())
        {
            return response()->json(
                [
                    'msg' => "Registration failed repeated email"
                ]
            );
        }
        if (!($credentials['password'] == $credentials['password_repetition']))
        {
            echo 'error in password';
            return response()->json([
                'msg' => "Passwords not Matching"
            ]);
        }
        $user = User::create($credentials);
        $tokenCookie = $this->tokenService->createTokenCookie($user);
        
        return response()->json([
            'user' => $user,
            'msg' => 'Registration success'
        ])->withCookie($tokenCookie);

        

    }

}


