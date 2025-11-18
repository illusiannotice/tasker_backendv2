<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Services\LoginService;
use App\Services\RegisterService;
use App\Services\LogoutService;
use App\Services\ValidationService;
use App\Services\TokenService;

class UsersController extends Controller
{


    public function register(RegisterRequest $request)
    {
        $tokenService = new TokenService;
        $regService = new RegisterService($tokenService);

        return $regService->createUser($request->all());
        
    }
    public function login(LoginRequest $request) {
        $tokenService = new TokenService;
        $loginService = new LoginService($tokenService);
        
        return $loginService->loginUser($request->all());

    }
    public function getUser(Request $request){
    
        return response()->json([
            'user' => $request->user()
        ]);
    }
    
    public function logout(Request $request){
        $tokenService = new TokenService;
        $logoutService = new LogoutService($tokenService);
        $user = $request->user();
        return $logoutService->logoutUser($user);
    }
}
