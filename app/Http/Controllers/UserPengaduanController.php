<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\KategoryPengaduan;
use Illuminate\Http\Request;

class UserPengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::with('kategory')->get();

        return view('pages.users.pengaduanku.index', compact('pengaduans'));
    }

    public function create()
    {
        $kategoris = KategoryPengaduan::all();

        return view('pages.users.pengaduanku.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategory_id' => 'required',
            'isi_laporan' => 'required',
        ]);

        $foto = null;

        if ($request->hasFile('filePengaduan')) {
            $foto = $request->file('filePengaduan')
                ->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'masyarakat_id' => 1,
            'kategory_id' => $request->kategory_id,
            'tgl_pengaduan' => now(),
            'isi_laporan' => $request->isi_laporan,
            'foto' => $foto,
            'status' => 'Proses',
        ]);

        return redirect()->route('pengaduanku.index')
            ->with('success', 'Pengaduan berhasil ditambahkan');
    }
}