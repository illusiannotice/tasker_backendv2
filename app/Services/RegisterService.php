<?php

namespace App\Services;


use App\Models\User;
use App\Services\TokenService;
use Symfony\Component\HttpFoundation\Response;

class RegisterService
{

    protected $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }
    
    public function createUser(array $credentials)
    {
        try{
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
            $credentials["password"] = bcrypt($credentials["password"]); 
            $user = User::create($credentials);
            auth()->setUser($user);
            $tokenCookie = $this->tokenService->createTokenCookie($user);
            
            return response()->json([
                'user' => $user,
                'msg' => 'Registration success'
            ])->withCookie($tokenCookie);
        }catch(\Exception $err){
            return response()->json([
                'msg'=>'failed'
            ], Response::HTTP_CONFLICT);
        }
        

    }

}


