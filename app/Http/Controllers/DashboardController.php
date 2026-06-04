<?php

namespace App\Http\Controllers;

use App\Models\KategoryPengaduan;
use App\Models\Pengaduan;
use App\Models\Users;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.admin.dashboard.index', [
            'title'           => 'APM | Dashboard',
            'header'          => 'Dashboard',
            'breadcrumb1'     => 'Dashboard',
            'breadcrumb2'     => 'Index',
            'totalMasyarakat' => Users::where('role', 'masyarakat')->count(),
            'totalKategori'   => KategoryPengaduan::count(),
            'totalPengaduan'  => Pengaduan::count(),
            'totalBaru'       => Pengaduan::whereRaw('LOWER(status) = ?', ['new'])->count(),
            'laporanTerbaru'  => Pengaduan::with(['masyarakat', 'kategory'])->latest()->take(10)->get(),
        ]);
    }
}
