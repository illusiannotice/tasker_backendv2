<?php 

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class TokenService
{
    public function createTokenCookie(User $user, string $token_name = 'web-ap')
    {
        $token = $this->generateToken($user);

        return cookie(
            'auth_token',
            $token,
            60 * 24 * 7,
            '/',
            "127.0.0.1",
            false,
            true,
            false,
            'lax'
        );

    }

    private function generateToken(User $user)
    {
        $data = [
            'user_id' => $user->id,
            'email' => $user->email,
            'seed' => Str::random(40),
            'timestamp' => now()->timestamp,
            'expires' => now()->addDays(7)->timestamp
        ];
        return encrypt($data);
    }

    public function validateToken(string $token)
    {
        try{
            $data = decrypt($token);

            if (now()->timestamp > $data['expires']){
                return null;
            }
            return User::find($data['user_id']);
        }catch(\Exception $err){
            return null;
        }
    }

    public function clearTokenCookie()
    {
        return Cookie::forget('auth_token');
    }
}