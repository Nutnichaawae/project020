<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Handle login response and redirect by role.
     */
    public function toResponse($request)
    {
        $user = $request->user();

        switch ($user->role) {
            case 'admin':
                return redirect()->intended('/admin/dashboard');
            case 'hp':
                return redirect()->intended('/hp/dashboard');
            case 'vhv':
                return redirect()->intended('/vhv/dashboard');
            case 'dho':
                return redirect()->intended('/dho/dashboard');
            case 'pho':
                return redirect()->intended('/pho/dashboard');
            default:
                return redirect()->intended('/home');
        }
    }
}
