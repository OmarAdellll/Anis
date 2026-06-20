<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ShelterAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.shelter-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $shelter = Shelter::where('email', $request->email)->first();

        if (! $shelter || ! Hash::check($request->password, $shelter->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.']);
        }

        if ($shelter->status === 'pending') {
            return back()->withErrors(['email' => 'Account pending admin approval.']);
        }

        if ($shelter->status === 'rejected') {
            return back()->withErrors(['email' => 'Your application was rejected.']);
        }

       Auth::guard('web')->logout();
Auth::guard('shelter')->login($shelter);
$request->session()->regenerate();

return redirect()->route('home');
    }

    public function showRegister()
    {
        return view('auth.shelter-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:shelters,email',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'required|string|max:20',
            'address'  => 'required|string',
            'city'     => 'required|string|max:100',
        ]);

        Shelter::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'address'  => $request->address,
            'city'     => $request->city,
            'status'   => 'pending',
        ]);

        return redirect()->route('shelter.login')
                         ->with('success', 'Registered! Wait for admin approval.');
    }

    public function logout(Request $request)
    {
        Auth::guard('shelter')->logout();
        return redirect()->route('shelter.login');
    }
}