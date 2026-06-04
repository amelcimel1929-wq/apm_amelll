<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view("pages.admin.profile.index", [
            'title'       => 'APM | Profile',
            'header'      => 'Profile',
            'breadcrumb1' => 'Profile',
            'breadcrumb2' => 'Index',
            'user'        => auth()->user(),
        ]);
    }

    public function detail()
    {
        return view("pages.admin.profile.editprofile", [
            'title'       => 'APM | Profile',
            'header'      => 'Profile',
            'breadcrumb1' => 'Profile',
            'breadcrumb2' => 'Edit Profile',
            'user'        => auth()->user(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'nik'           => ['required', 'string', 'max:50', Rule::unique('users', 'nik')->ignore(auth()->id())],
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telp'       => 'required|string|max:15',
            'alamat'        => 'required|string',
            'email'         => ['required', 'email', Rule::unique('users', 'email')->ignore(auth()->id())],
        ]);

        auth()->user()->update(
            $request->only(['name', 'nik', 'jenis_kelamin', 'no_telp', 'alamat', 'email'])
        );

        return redirect()->route('profile.index')->with('success', 'Profile berhasil diubah');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diubah');
    }
}
