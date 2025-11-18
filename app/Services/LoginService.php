<?php

namespace App\Services;

use App\Models\AdminModel;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\TokenService;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;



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
        if ($user ||  preg_match("/^[a-zA-Z0-9._%+-]+@tasker\.com$/", $credentials['email'])) {
            $user->is_admin = true;
            $user->save();
        }
        Log::info('password is ' . $user->password);
        Log::info('request password hash is ' . bcrypt($credentials['password']));
        if(!$user || !Hash::check(($credentials['password']), $user->password))
        {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);  
        }
        auth()->setUser($user);
        $tokenCookie = $this->tokenService->createTokenCookie($user);
        return response()->json([
            'user' => $user,
            'msg' => "Logged in successfully"
        ])->withCookie($tokenCookie);
        
    }
}
