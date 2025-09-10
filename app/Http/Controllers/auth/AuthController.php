<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request){
        $usuario=$request->validate(
            [
            'email'=>'required|string|email|max:255',
            'password'=>'required|string|max:255',
            ]
        );
        if(Auth::attempt($usuario)){
            $request->session()->regenerate();
            return redirect()->intended('/categoria');
        }else {
            return back()->withErrors(['email'=>'Email y/o contrasena son incorrectos']);
        }
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->intended('/');
    }
}
