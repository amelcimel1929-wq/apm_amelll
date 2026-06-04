<?php

namespace App\Http\Controllers;

use App\Models\Tanggapan;
use Illuminate\Http\Request;

class TanggapanController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
        ]);

        Tanggapan::create([
            'user_id'       => auth()->id(),
            'pengaduan_id'  => $id,
            'tgl_tanggapan' => now()->toDateString(),
            'tanggapan'     => $request->tanggapan,
        ]);

        return redirect()->route('laporanmasuk.detail', $id)->with('success', 'Tanggapan berhasil dikirim.');
    }
}
