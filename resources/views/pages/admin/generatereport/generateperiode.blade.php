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
                        <strong>Laporan Pengaduan Bulan : {{ $namaBulan }} {{ $tahun }}</strong>
                        @if($status)
                            &nbsp;| Status: <strong>{{ ucfirst($status) }}</strong>
                        @endif
                    </div>
                </div>

                <div class="container-responsive mt-3">
                    <table class="table table-bordered table-hover table-report">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal Pengaduan</th>
                                <th>Kategori Pengaduan</th>
                                <th>Nama Masyarakat</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengaduans as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tgl_pengaduan)->isoFormat('D MMMM Y') }}</td>
                                <td>{{ $p->kategory->nama_kategori ?? '-' }}</td>
                                <td>{{ $p->masyarakat->name ?? '-' }}</td>
                                <td>{{ ucfirst(strtolower($p->status)) }}</td>
                                <td></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data pengaduan pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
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
