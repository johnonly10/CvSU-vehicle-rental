<?php

namespace App\Http\Controllers\AdminAuth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Encryption_DecryptionController;

class LoginController extends Controller
{
    // Define where to redirect admin users after login
    protected $redirectTo = RouteServiceProvider::ADMIN; // Ensure this is defined in RouteServiceProvider

    public function __construct()
    {
        // Use the 'guest:admin' middleware to restrict access to guests only, except for logout
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('admin.adminLogin'); // Ensure this view exists
    }

    /**
     * Handle an admin login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate incoming request data
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt to retrieve the user with the given email and role 'admin'
        $user = User::where('email', $request->input('email'))
                    ->where('role', 'admin')
                    ->first();

        if ($user) {
            // Initialize your custom encryption/decryption controller
            $encryptionController = new Encryption_DecryptionController();

            // Compare the provided password with the stored password
            if ($encryptionController->comparePasswords($user->password, $request->input('password'))) {
                // Log in the user
                Auth::login($user, $request->filled('remember'));

                // Redirect to the intended admin dashboard
                return redirect()->intended($this->redirectTo);
            }
        }

        // If authentication fails, redirect back with an error message
        return back()->withErrors([
            'email' => 'Invalid email or password!',
        ])->withInput($request->only('email'));
    }

    /**
     * Log the admin user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout(); // Logs out the current user

        // Invalidate the session and regenerate the CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the admin login page
        return redirect('/admin/login');
    }
}
