<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class PegawaiController extends Controller
{
    public function index()
    {
        return view('pages.admin.pegawai.index', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Index',
            'dataPegawai' => Users::whereIn('role', ['admin', 'petugas'])->get(),
        ]);
    }

    public function create()
    {
        return view('pages.admin.pegawai.create', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Create',
        ]);
    }

    public function store(Request $request)
    {
        $dataValidasi = $request->validate([
            'textNik' => 'required|string|max:50|unique:users,nik',
            'textNama' => 'required|string|max:255',
            'selectJenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'textNoTelp' => 'required|string|max:15',
            'textAlamat' => 'required|string',
            'textEmail' => 'required|email|unique:users,email',
            'textPassword' => 'required|string|min:6',
            'selectJabatan' => 'required|in:admin,petugas',
        ]);

        $pegawai = new Users();
        $pegawai->id = (string) Str::uuid();
        $pegawai->nik = $dataValidasi['textNik'];
        $pegawai->name = $dataValidasi['textNama'];
        $pegawai->jenis_kelamin = $dataValidasi['selectJenisKelamin'];
        $pegawai->no_telp = $dataValidasi['textNoTelp'];
        $pegawai->alamat = $dataValidasi['textAlamat'];
        $pegawai->email = $dataValidasi['textEmail'];
        $pegawai->password = bcrypt($dataValidasi['textPassword']);
        $pegawai->role = $dataValidasi['selectJabatan'];

        $pegawai->save();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        return view('pages.admin.pegawai.edit', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Edit',
            'dataPegawai' => Users::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $pegawai = Users::findOrFail($id);

        $dataValidasi = $request->validate([
            'textNik' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'nik')->ignore($pegawai->id),
            ],
            'textNama' => 'required|string|max:255',
            'selectJenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'textNoTelp' => 'required|string|max:15',
            'textAlamat' => 'required|string',
            'textEmail' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($pegawai->id),
            ],
            'textPassword' => 'nullable|string|min:6',
            'selectJabatan' => 'required|in:admin,petugas',
        ]);

        $pegawai->nik = $dataValidasi['textNik'];
        $pegawai->name = $dataValidasi['textNama'];
        $pegawai->jenis_kelamin = $dataValidasi['selectJenisKelamin'];
        $pegawai->no_telp = $dataValidasi['textNoTelp'];
        $pegawai->alamat = $dataValidasi['textAlamat'];
        $pegawai->email = $dataValidasi['textEmail'];
        $pegawai->role = $dataValidasi['selectJabatan'];

        if ($request->filled('textPassword')) {
            $pegawai->password = bcrypt($dataValidasi['textPassword']);
        }

        $pegawai->save();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        //
    }
}