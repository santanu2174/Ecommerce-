<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('front.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'login_as' => 'required',
        ]);

        if ($request->login_as === 'customer') {
            $user = User::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                Auth::login($user);
                return redirect('/')->with('success', 'User successfully logged in!');
            } else {
                return back()->withErrors(['email' => 'Invalid Email and Password'])->withInput();
            }
        } elseif ($request->login_as === 'vendor') {
            $vendor = \App\Models\Vendor::where('email', $request->email)->first();
            if ($vendor && \Illuminate\Support\Facades\Hash::check($request->password, $vendor->password)) {
                Auth::login($vendor);
                return redirect('/')->with('success', 'Vendor successfully logged in!');
            } else {
                return back()->withErrors(['email' => 'Invalid Email and Password'])->withInput();
            }
        }
    }
}
