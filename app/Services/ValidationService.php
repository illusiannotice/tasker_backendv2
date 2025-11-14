<?php 

namespace App\Services;

use Illuminate\Http\Request;


class ValidationService
{

    public function validateRegCredentials(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => [
                'required',
                'min:8',
                'regex:/[0-9]/',
                'regex:/[!@#$%^&*()_+\-=\[\]{};:\\|,.<>\/?]/',
            ],
            'password_repetition' => [
                'required',
                'min:8',
                'regex:/[0-9]/',
                'regex:/[!@#$%^&*()_+\-=\[\]{};:\\|,.<>\/?]/',
            ],
        ]);
        if($valid){
            return $valid;
        }
    }

    public function validateLoginCredentials(Request $request)
    {
        $valid = $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => [
                'required',
                'min:8',
                'regex:/[0-9]/',
                'regex:/[!@#$%^&*()_+\-=\[\]{};:\\|,.<>\/?]/',
            ]
        ]);
        if($valid){
            return $valid;
        }
    }



}




