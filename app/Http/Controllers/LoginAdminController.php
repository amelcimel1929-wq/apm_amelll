<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginAdminController extends Controller
{
    public function index()
    {
        return view('pages.admin.loginadmin');
    }
    // Authentication
    public function authadmin(Request $request)
    {
       $dataValidasi = $request->validate([
        'email'     => 'required|email',
        'password'  => 'required'
       ]);

       if(Auth::attempt($dataValidasi)){
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
       }else{
        return redirect('/loginadmin')->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
       }
    }
    public function signout.admin(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/loginadmin');
    }
}
