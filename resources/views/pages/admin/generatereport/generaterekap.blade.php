@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="container mt-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <button onclick="window.print()" class="btn btn-secondary btn-md">
                        <i class="fa fa-print"></i> Cetak Laporan
                    </button>
                </div>
                <a href="{{ route('generatereport.index') }}" class="btn btn-warning btn-md">
                    <i class="fa fa-undo"></i> Kembali
                </a>
            </div>
            <div class="card-body report">
                <div class="row">
                    <div class="col-md-12">
                        <div class="h-report">APM Masyarakat Seluruh Indonesia</div>
                        <div class="h-report-detail">
                            <i class="fa fa-bars"></i> Jl. Banyu Mengalir No. 123 Jawa Barat KP. 12345
                            &nbsp; <i class="fa fa-phone"></i> +1 1233456788
                        </div>
                        <hr>
                    </div>
                    <div class="col-md-12 mb-2">
                        <strong>Rekap Pengaduan Bulan : {{ $namaBulan }} {{ $tahun }}</strong>
                    </div>
                </div>

                <div class="container-responsive mt-3">
                    <table class="table table-bordered table-hover table-report">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jenis Pengaduan</th>
                                <th>Jumlah Pengaduan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $i => $kat)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $kat->nama_kategori }}</td>
                                <td>{{ $kat->jumlah }}</td>
                                <td></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($kategoris->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right">Total</th>
                                <th>{{ $kategoris->sum('jumlah') }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-8"></div>
                    <div class="col-md-4">
                        {{ $namaBulan }} {{ $tahun }} <br>
                        Petugas
                        <br><br><br>
                        <b>{{ auth()->user()->name }}</b>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
