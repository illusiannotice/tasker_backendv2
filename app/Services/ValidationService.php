<?php 

namespace App\Services;

use Illuminate\Http\Request;


class ValidationService
{

    public function validateRegCredentials(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string|regex:^(?=.*[0-9])(?=.*[!@#$%^&*()_+\-=\[\]{};:\\|,.<>\/?]).{8,}$',
            'password_repetition' => 'required|string|regex:^(?=.*[0-9])(?=.*[!@#$%^&*()_+\-=\[\]{};:\\|,.<>\/?]).{8,}$'
        ]);
        if($valid){
            return $valid;
        }
    }

    public function validateLoginCredentials(Request $request)
    {
        $valid = $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string|regex:^(?=.*[0-9])(?=.*[!@#$%^&*()_+\-=\[\]{};:\\|,.<>\/?]).{8,}$',
        ]);
        if($valid){
            return $valid;
        }
    }



}




