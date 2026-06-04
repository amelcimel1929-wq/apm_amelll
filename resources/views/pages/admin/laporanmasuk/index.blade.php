@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Laporan Masuk</h3>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{-- Filter --}}
                    <form method="GET" action="{{ route('laporanmasuk.index') }}">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label>Filter Berdasarkan Status</label>
                                <select name="status" class="form form-control" onchange="this.form.submit()">
                                    <option value="">-- Semua Status --</option>
                                    <option value="new"     {{ request('status') === 'new'     ? 'selected' : '' }}>New</option>
                                    <option value="proses"  {{ request('status') === 'proses'  ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Filter Berdasarkan Kategori</label>
                                <select name="kategory_id" class="form form-control" onchange="this.form.submit()">
                                    <option value="">-- Semua Kategori --</option>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id }}" {{ request('kategory_id') == $kat->id ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tanggal Pengaduan</th>
                                        <th>Isi Laporan</th>
                                        <th>Nama Pengadu</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengaduans as $i => $p)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($p->tgl_pengaduan)->format('d M Y') }}</td>
                                        <td>{{ Str::limit($p->isi_laporan, 60) }}</td>
                                        <td>{{ $p->masyarakat->name ?? '-' }}</td>
                                        <td>{{ $p->kategory->nama_kategori ?? '-' }}</td>
                                        <td>
                                            @php $status = strtolower($p->status) @endphp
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
                                            <a href="{{ route('laporanmasuk.detail', $p->id) }}"
                                               class="btn btn-outline-primary btn-xs" title="Detail">
                                                <i class="fa fa-list"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada laporan masuk.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
