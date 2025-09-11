<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Login extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {

        // return dd($request->all()); // Menampilkan data yang di kirim lewat form login

        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required|string|min:8',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->route('app.dashboard');
        }

        return redirect()->route('login')->with('error', 'Email atau password salah');
    }
}
