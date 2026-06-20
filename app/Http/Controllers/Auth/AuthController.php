<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // ─── Normal Login ─────────────────────────────────────────
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

       if (Auth::attempt($request->only('email', 'password'))) {
    Auth::guard('shelter')->logout();
    $request->session()->regenerate();

            if (Auth::user()->isBanned()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been banned.']);
            }

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // ─── Normal Register ───────────────────────────────────────
    public function showRegister()
    {
        return view('auth.register');
    }

   public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'phone'    => 'required|string|max:20',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'password' => Hash::make($request->password),
        'role'     => 'user',
        'status'   => 'active',
    ]);

    Auth::guard('shelter')->logout();
    Auth::login($user);

    return redirect()->route('home');
}

    // ─── Logout ────────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ─── Google ────────────────────────────────────────────────
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                             ->withErrors(['email' => 'Google login failed. Please try again.']);
        }

        $user = User::where('google_id', $socialUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                $user->update(['google_id' => $socialUser->getId()]);
            } else {
                $user = User::create([
                    'name'              => $socialUser->getName(),
                    'email'             => $socialUser->getEmail(),
                    'google_id'         => $socialUser->getId(),
                    'password'          => Hash::make(str()->random(24)),
                    'profile_image'     => $socialUser->getAvatar(),
                    'role'              => 'user',
                    'status'            => 'active',
                    'email_verified_at' => now(),
                ]);
            }
        }

        if ($user->isBanned()) {
            return redirect()->route('login')
                             ->withErrors(['email' => 'Your account has been banned.']);
        }

      Auth::guard('shelter')->logout();
Auth::login($user);
return redirect()->route('home');
    }

    // ─── Facebook ──────────────────────────────────────────────
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $socialUser = Socialite::driver('facebook')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                             ->withErrors(['email' => 'Facebook login failed. Please try again.']);
        }

        $user = User::where('facebook_id', $socialUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                $user->update(['facebook_id' => $socialUser->getId()]);
            } else {
                $user = User::create([
                    'name'              => $socialUser->getName(),
                    'email'             => $socialUser->getEmail(),
                    'facebook_id'       => $socialUser->getId(),
                    'password'          => Hash::make(str()->random(24)),
                    'profile_image'     => $socialUser->getAvatar(),
                    'role'              => 'user',
                    'status'            => 'active',
                    'email_verified_at' => now(),
                ]);
            }
        }

        if ($user->isBanned()) {
            return redirect()->route('login')
                             ->withErrors(['email' => 'Your account has been banned.']);
        }

     Auth::guard('shelter')->logout();
Auth::login($user);
return redirect()->route('home');
    }
}