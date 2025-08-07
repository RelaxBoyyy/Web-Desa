<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('backend.login');
    }

    function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email Dibutuhkan',
            'password.required' => 'Password Dibutuhkan'
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        if (Auth::attempt($infologin)) {
            $user = Auth::user(); // Sekarang user sudah login
            if ($user->role == 'admin') {
                return redirect()->route('backend.dashboard')->with('Success', 'Kamu berhasil Log in');
            }
        } else {
            return redirect()->route('backend.login')->with('failed', 'Email dan Password Salah');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('backend.login')->with('success', 'Berhasil logout');
    }
}
