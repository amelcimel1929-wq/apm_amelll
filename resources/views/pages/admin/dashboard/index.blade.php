@extends("layouts.layoutadmin")
@section("content")
<section class="content">
    <div class="container-fluid">

        {{-- Stat Cards --}}
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Masyarakat</span>
                        <span class="info-box-number">{{ $totalMasyarakat }}</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Kategori Pengaduan</span>
                        <span class="info-box-number">{{ $totalKategori }}</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-red elevation-1"><i class="fa fa-retweet"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Laporan Pengaduan</span>
                        <span class="info-box-number">{{ $totalPengaduan }}</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-green elevation-1"><i class="fa fa-envelope"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Laporan Baru</span>
                        <span class="info-box-number">{{ $totalBaru }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Laporan Terbaru --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Data Laporan Masuk
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tgl Pengaduan</th>
                                    <th>Isi Laporan</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporanTerbaru as $i => $laporan)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tgl_pengaduan)->format('d-m-Y') }}</td>
                                    <td>{{ Str::limit($laporan->isi_laporan, 50) }}</td>
                                    <td>{{ $laporan->kategory->nama_kategori ?? '-' }}</td>
                                    <td>
                                        @php $status = strtolower($laporan->status) @endphp
                                        @if($status === 'new')
                                            <span class="badge badge-primary">New</span>
                                        @elseif($status === 'proses')
                                            <span class="badge badge-warning">Proses</span>
                                        @elseif($status === 'selesai')
                                            <span class="badge badge-success">Selesai</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('laporanmasuk.detail', $laporan->id) }}"
                                           class="btn btn-primary btn-xs">
                                            <i class="fa fa-list"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada laporan masuk.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
