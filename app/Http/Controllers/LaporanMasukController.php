<?php

namespace App\Http\Controllers;

use App\Models\KategoryPengaduan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class LaporanMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['masyarakat', 'kategory']);

        if ($request->filled('status')) {
            $query->whereRaw('LOWER(status) = ?', [strtolower($request->status)]);
        }

        if ($request->filled('kategory_id')) {
            $query->where('kategory_id', $request->kategory_id);
        }

        return view('pages.admin.laporanmasuk.index', [
            'title'       => 'APM | Laporan Masuk',
            'header'      => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Index',
            'pengaduans'  => $query->latest()->get(),
            'kategoris'   => KategoryPengaduan::all(),
        ]);
    }

    public function detail($id)
    {
        $pengaduan = Pengaduan::with(['masyarakat', 'kategory', 'tanggapans.user'])->findOrFail($id);

        return view('pages.admin.laporanmasuk.detail', [
            'title'       => 'APM | Laporan Masuk',
            'header'      => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Detail',
            'pengaduan'   => $pengaduan,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,proses,selesai,ditolak',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = $request->status;
        $pengaduan->save();

        return redirect()->route('laporanmasuk.detail', $id)->with('success', 'Status berhasil diperbarui.');
    }
}
