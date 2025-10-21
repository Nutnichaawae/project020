<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * แสดงหน้า login
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * จัดการ login
     */
    public function store(Request $request)
    {
        // ตรวจสอบข้อมูลการ login
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // พยายาม login
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('ข้อมูลไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง.'),
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // ✅ แยกหน้า Dashboard ตาม role
        switch ($user->role) {
            case 'vhv':
                return redirect()->route('vhv.dashboard');
            case 'hp':
                return redirect()->route('hp.dashboard');
            case 'dho':
                return redirect()->route('dho.dashboard');
            case 'pho':
                return redirect()->route('pho.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            default:
                return redirect()->route('home');
        }
    }

    /**
     * Logout
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
