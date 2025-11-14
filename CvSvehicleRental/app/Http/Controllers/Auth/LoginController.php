<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Encryption_DecryptionController;

class LoginController extends Controller
{
    protected function redirectTo()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return RouteServiceProvider::ADMIN;
        }
        return RouteServiceProvider::HOME;
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login'); 
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->input('email'))->first();

        if ($user) {
            $encryptionController = new Encryption_DecryptionController();

            if ($encryptionController->comparePasswords($user->password, $request->input('password'))) {
                Auth::login($user, $request->filled('remember'));
                return redirect()->intended($this->redirectTo());
            }
        }

        return back()->withErrors([
            'email' => 'Invalid email or password!',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
