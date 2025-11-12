<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\LoginService;
use App\Services\RegisterService;
use App\Services\LogoutService;
use App\Services\ValidationService;
use App\Services\TokenService;
use Illuminate\Auth\Events\Validated;

class UsersController extends Controller
{


    public function register(Request $request)
    {
        $validator = new ValidationService;
        $validated = $validator->validateRegCredentials($request);
        $tokenService = new TokenService;
        $regService = new RegisterService($tokenService);

        return $regService->createUser($validated);
        
    }
    public function login(Request $request) {
        $validator = new ValidationService;
        $validated = $validator->validateLoginCredentials($request);
        $tokenService = new TokenService;
        $loginService = new LoginService($tokenService);
        
        return $loginService->loginUser($validated);

    }
    public function getUser(Request $request){
    
        return response()->json($request->user());
    }
    
    public function logout(Request $request){
        $tokenService = new TokenService;
        $logoutService = new LogoutService($tokenService);
        
        return $logoutService->logoutUser();
    }
}
