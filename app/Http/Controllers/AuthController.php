<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Show custom login form
    public function showLogin()
    {
        return view('auth.login'); 
    }

    // Redirect to Google OAuth
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['access_type' => 'offline']) // PKCE support
            ->redirect();
    }

    // Handle Google callback
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Store user info in session
        session([
            'user' => [
                'id' => $googleUser->id,
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'avatar' => $googleUser->avatar,
            ]
        ]);

        return redirect('/dashboard');
    }

    // Protected dashboard
    public function dashboard()
    {
        $user = session('user');
        return view('dashboard', compact('user'));
    }

    // Logout
    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}
