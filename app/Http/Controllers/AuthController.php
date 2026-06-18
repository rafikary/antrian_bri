<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function index()
    {
        return view('login');
    }
    public function post(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if (Auth::attempt(['username' => $username, 'password' => $password])) {
            if (Auth::user()->role == 'teller'||Auth::user()->role == 'cs') {
                return redirect()->route('call-antrian');
            } 
           
            return redirect()->route('dashboard');
        } else {
            return redirect()
                ->back()
                ->withErrors(['Invalid credentials']);
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
