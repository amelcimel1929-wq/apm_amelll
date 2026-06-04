<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\KategoryPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::with('kategory')
            ->where('masyarakat_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.users.pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        $kategoris = KategoryPengaduan::all();

        return view('pages.users.pengaduan.create', compact('kategoris'));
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
            'masyarakat_id' => Auth::id(),
            'kategory_id'   => $request->kategory_id,
            'tgl_pengaduan' => now(),
            'isi_laporan'   => $request->isi_laporan,
            'foto'          => $foto,
            'status'        => 'new',
        ]);

        return redirect()->route('pengaduanku.index')
            ->with('success', 'Pengaduan berhasil ditambahkan');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with(['kategory', 'tanggapans.user'])
            ->where('masyarakat_id', Auth::id())
            ->findOrFail($id);

        return view('pages.users.pengaduan.show', compact('pengaduan'));
    }
}
