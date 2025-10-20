<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('front.register');
    }

    public function register(Request $request)
    {
        if ($request->register_as === 'customer') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'mobile' => 'required',
                'password' => 'required|min:6',
            ]);
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            return redirect('login')->with('success', 'User registration successfully!');
        } elseif ($request->register_as === 'vendor') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:vendors,email',
                'mobile' => 'required',
                'password' => 'required|min:6',
            ]);
            \App\Models\Vendor::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
            ]);
            return redirect('login')->with('success', 'Vendor registration successfully!');
        }
    }
}
