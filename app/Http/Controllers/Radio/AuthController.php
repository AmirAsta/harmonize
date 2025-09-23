<?php

namespace App\Http\Controllers\Radio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('radio.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'mobile' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('mobile', $request->mobile)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->route('radio.dashboard');
        }

        return back()->withErrors(['mobile' => 'شماره موبایل یا رمز اشتباه است.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('radio.login');
    }
}
