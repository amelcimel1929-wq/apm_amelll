<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    public function index()
    {
        return view('pages.users.profile.index', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'textNik'            => ['required', 'string', 'max:50', Rule::unique('users', 'nik')->ignore(auth()->id())],
            'textNama'           => 'required|string|max:255',
            'selectJenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'textNomorTelepon'   => 'required|string|max:15',
            'textAlamat'         => 'required|string',
            'textEmail'          => ['required', 'email', Rule::unique('users', 'email')->ignore(auth()->id())],
        ]);

        auth()->user()->update([
            'nik'           => $request->textNik,
            'name'          => $request->textNama,
            'jenis_kelamin' => $request->selectJenisKelamin,
            'no_telp'       => $request->textNomorTelepon,
            'alamat'        => $request->textAlamat,
            'email'         => $request->textEmail,
        ]);

        return redirect()->route('profileuser.index')->with('success', 'Profile berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'currentPassword'          => 'required',
            'textPassword'             => 'required|string|min:6|confirmed',
            'textPassword_confirmation' => 'required',
        ], [
            'textPassword.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if (!Hash::check($request->currentPassword, auth()->user()->password)) {
            return back()->withErrors(['currentPassword' => 'Password saat ini salah.'])->with('active_tab', 'password');
        }

        auth()->user()->update([
            'password' => Hash::make($request->textPassword),
        ]);

        return redirect()->route('profileuser.index')->with('success', 'Password berhasil diperbarui.');
    }
}
