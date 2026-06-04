<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginMasyarakatController extends Controller
{
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = Users::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['login_email' => 'Email tidak terdaftar.'])->withInput()->with('active_tab', 'login');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login_password' => 'Password salah.'])->withInput()->with('active_tab', 'login');
        }

        if ($user->role !== 'masyarakat') {
            return back()->withErrors(['login_email' => 'Akses hanya untuk masyarakat.'])->withInput()->with('active_tab', 'login');
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/pengaduanku');
    }

    public function register(Request $request)
    {
        $request->validate([
            'textNik'             => 'required|string|max:50|unique:users,nik',
            'textNama'            => 'required|string|max:255',
            'selectJenisKelamin'  => 'required|in:Laki-laki,Perempuan',
            'textNomorTelepon'    => 'required|string|max:15',
            'textAlamat'          => 'required|string',
            'textEmail'           => 'required|email|unique:users,email',
            'textPassword'        => 'required|string|min:6',
        ], [
            'textNik.unique'   => 'NIK sudah terdaftar.',
            'textEmail.unique' => 'Email sudah terdaftar.',
        ]);

        $user = new Users();
        $user->id           = (string) Str::uuid();
        $user->nik          = $request->textNik;
        $user->name         = $request->textNama;
        $user->jenis_kelamin = $request->selectJenisKelamin;
        $user->no_telp      = $request->textNomorTelepon;
        $user->alamat       = $request->textAlamat;
        $user->email        = $request->textEmail;
        $user->password     = bcrypt($request->textPassword);
        $user->role         = 'masyarakat';
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/pengaduanku');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
