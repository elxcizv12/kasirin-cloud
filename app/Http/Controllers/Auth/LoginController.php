<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $errors = [];

        if ($request->missing('email')) {
            $errors['email'] = 'Email wajib diisi.';
        }

        if ($request->missing('password')) {
            $errors['password'] = 'Password wajib diisi.';
        }

        if (empty($errors)) {
            $errors['email'] = 'Email atau password salah. Silakan coba lagi.';
        }

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors($errors);
    }

    public function loggedOut(Request $request)
    {
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
