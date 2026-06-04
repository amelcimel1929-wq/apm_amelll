<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MasyarakatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("pages.admin.masyarakat.index",[
            'title' => 'APM | Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
            'breadcrumb2' => 'Index',
            'dataMasyarakat' => Users::where('role', 'masyarakat',)->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("pages.admin.masyarakat.create",[
            'title' => 'APM | Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
            'breadcrumb2' => 'Create',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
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
        ]);

        $masyarakat = new Users();
        $masyarakat->id = (string) Str::uuid();
        $masyarakat->nik = $dataValidasi['textNik'];
        $masyarakat->name = $dataValidasi['textNama'];
        $masyarakat->jenis_kelamin = $dataValidasi['selectJenisKelamin'];
        $masyarakat->no_telp = $dataValidasi['textNoTelp'];
        $masyarakat->alamat = $dataValidasi['textAlamat'];
        $masyarakat->email = $dataValidasi['textEmail'];
        $masyarakat->password = bcrypt($dataValidasi['textPassword']);
        $masyarakat->role = 'masyarakat';
        $masyarakat->save();

        return redirect()->route('masyarakat.index')->with('success', 'Data masyarakat berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view("pages.admin.masyarakat.edit",[
            'title' => 'APM | Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
            'breadcrumb2' => 'Edit',
            'dataMasyarakat' => Users::where('role', 'masyarakat',)->where('id', $id)->firstOrFail(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $masyarakat = Users::where('role', 'masyarakat',)->where('id', $id)->firstOrFail();

        $dataValidasi = $request->validate([
            'textNik' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'nik')->ignore($masyarakat->id),
            ],
            'textNama' => 'required|string|max:255',
            'selectJenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'textNoTelp' => 'required|string|max:15',
            'textAlamat' => 'required|string',
            'textEmail' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($masyarakat->id),
            ],
            'textPassword' => 'nullable|string|min:6',
        ]);

        $masyarakat->nik = $dataValidasi['textNik'];
        $masyarakat->name = $dataValidasi['textNama'];
        $masyarakat->jenis_kelamin = $dataValidasi['selectJenisKelamin'];
        $masyarakat->no_telp = $dataValidasi['textNoTelp'];
        $masyarakat->alamat = $dataValidasi['textAlamat'];
        $masyarakat->email = $dataValidasi['textEmail'];

        if ($request->filled('textPassword')) {
            $masyarakat->password = bcrypt($dataValidasi['textPassword']);
        }

        $masyarakat->save();

        return redirect()->route('masyarakat.index')->with('success', 'Data masyarakat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
