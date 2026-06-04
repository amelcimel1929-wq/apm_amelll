<?php

namespace App\Http\Controllers;

use App\Models\KategoryPengaduan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class GeneratReportController extends Controller
{
    public function index()
    {
        $tahuns = Pengaduan::selectRaw('YEAR(tgl_pengaduan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        if ($tahuns->isEmpty()) {
            $tahuns = collect([now()->year]);
        }

        return view('pages.admin.generatereport.index', [
            'title'       => 'APM | Generate Report',
            'header'      => 'Generate Report',
            'breadcrumb1' => 'Generate Report',
            'breadcrumb2' => 'Index',
            'tahuns'      => $tahuns,
        ]);
    }

    public function periode(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer',
        ]);

        $query = Pengaduan::with(['masyarakat', 'kategory'])
            ->whereMonth('tgl_pengaduan', $request->bulan)
            ->whereYear('tgl_pengaduan', $request->tahun);

        if ($request->filled('status')) {
            $query->whereRaw('LOWER(status) = ?', [strtolower($request->status)]);
        }

        $namaBulan = \Carbon\Carbon::createFromDate(null, $request->bulan, 1)
            ->locale('id')
            ->isoFormat('MMMM');

        return view('pages.admin.generatereport.generateperiode', [
            'title'       => 'APM | Generate Report',
            'header'      => 'Generate Report',
            'breadcrumb1' => 'Generate Report',
            'breadcrumb2' => 'Periode',
            'pengaduans'  => $query->orderBy('tgl_pengaduan')->get(),
            'namaBulan'   => $namaBulan,
            'tahun'       => $request->tahun,
            'status'      => $request->status,
        ]);
    }

    public function rekap(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer',
        ]);

        $kategoris = KategoryPengaduan::withCount(['pengaduans as jumlah' => function ($q) use ($request) {
            $q->whereMonth('tgl_pengaduan', $request->bulan)
              ->whereYear('tgl_pengaduan', $request->tahun);
        }])->get();

        $namaBulan = \Carbon\Carbon::createFromDate(null, $request->bulan, 1)
            ->locale('id')
            ->isoFormat('MMMM');

        return view('pages.admin.generatereport.generaterekap', [
            'title'       => 'APM | Generate Report',
            'header'      => 'Generate Report',
            'breadcrumb1' => 'Generate Report',
            'breadcrumb2' => 'Rekap',
            'kategoris'   => $kategoris,
            'namaBulan'   => $namaBulan,
            'tahun'       => $request->tahun,
        ]);
    }
}
