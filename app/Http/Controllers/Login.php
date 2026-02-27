<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Login extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function loginuser(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                $rute = route('dashboard');
            } else {
                $rute = route('kasir');
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil!',
                'url' => $rute
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Email atau password salah!'
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
