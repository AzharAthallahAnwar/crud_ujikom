<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        if(Auth::check()){
            return redirect()->route('dashboard');
        }else{
            return view('login');
        }
    }

    public function  actionLogin(Request $request)
    {
        $dataCek = [
            'username' => $request->username,
            'password'=> $request->password
        ];

        if(Auth::attempt($dataCek)){
            return redirect()->route('dashboard')->with('success', 'login berhasil');
        }else{
            return redirect('/login')->with('error','login gagal password atau username gagal');
        }
    }

    public function actionLogout()
    {
        Auth::logout();
        return redirect('/login')->with('success','logout berhasil');
    }
}
