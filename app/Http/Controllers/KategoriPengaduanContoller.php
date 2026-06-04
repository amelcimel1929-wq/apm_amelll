<?php

namespace App\Http\Controllers;

use App\Models\KategoryPengaduan;
use Illuminate\Http\Request;

class KategoriPengaduanContoller extends Controller
{
    public function index()
    {
        return view('pages.admin.kategori.index', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Index',
            'dataKategori' => KategoryPengaduan::all(),
        ]);
    }

    public function create()
    {
        return view('pages.admin.kategori.create', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Create',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
        ]);

        KategoryPengaduan::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        return view('pages.admin.kategori.edit', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Edit',
            'dataKategori' => KategoryPengaduan::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $kategori = KategoryPengaduan::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diubah');
    }

    public function destroy(string $id)
    {
        KategoryPengaduan::destroy($id);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}