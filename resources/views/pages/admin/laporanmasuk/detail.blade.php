@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Laporan Masuk</h3>
                    <div class="card-tools">
                        <a href="{{ route('laporanmasuk.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{-- Info Pengaduan --}}
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Kategori Pengaduan</th>
                                    <td>: {{ $pengaduan->kategory->nama_kategori ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Laporan</th>
                                    <td>: {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>:
                                        @php $status = strtolower($pengaduan->status) @endphp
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
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">NIK Pelapor</th>
                                    <td>: {{ $pengaduan->masyarakat->nik ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Pelapor</th>
                                    <td>: {{ $pengaduan->masyarakat->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No. Telepon</th>
                                    <td>: {{ $pengaduan->masyarakat->no_telp ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Update Status --}}
                    <form action="{{ route('laporanmasuk.updateStatus', $pengaduan->id) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PUT')
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label>Update Status</label>
                                <select name="status" class="form-control">
                                    <option value="new"     {{ $status === 'new'     ? 'selected' : '' }}>New</option>
                                    <option value="proses"  {{ $status === 'proses'  ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-2 mt-2">
                                <button type="submit" class="btn btn-outline-secondary btn-block">
                                    <i class="fa fa-retweet"></i> Update Status
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr>

                    {{-- Foto & Isi Laporan --}}
                    <div class="row">
                        @if($pengaduan->foto)
                        <div class="col-md-6">
                            <img src="{{ Storage::url($pengaduan->foto) }}" alt="Foto Pengaduan"
                                 class="img img-fluid" style="border-radius:10px; max-height:300px;">
                        </div>
                        @endif
                        <div class="col-md-{{ $pengaduan->foto ? '6' : '12' }}">
                            <h6>Isi Laporan:</h6>
                            <p>{{ $pengaduan->isi_laporan }}</p>
                        </div>
                    </div>

                    <hr>

                    {{-- Daftar Tanggapan --}}
                    <h6>Tanggapan ({{ $pengaduan->tanggapans->count() }})</h6>
                    @forelse($pengaduan->tanggapans as $t)
                    <div class="post clearfix mb-3">
                        <div class="user-block">
                            <img class="img-circle img-bordered-sm"
                                 src="{{ asset('dist/img/default-150x150.png') }}" alt="User Image">
                            <span class="username">
                                <a href="#">{{ $t->user->name ?? 'Petugas' }}</a>
                            </span>
                            <span class="description">ditanggapi {{ \Carbon\Carbon::parse($t->tgl_tanggapan)->format('d M Y') }}</span>
                        </div>
                        <p>{{ $t->tanggapan }}</p>
                    </div>
                    @empty
                    <p class="text-muted">Belum ada tanggapan.</p>
                    @endforelse

                    {{-- Form Kirim Tanggapan --}}
                    <form action="{{ route('tanggapan.store', $pengaduan->id) }}" method="POST">
                        @csrf
                        @error('tanggapan')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <div class="input-group input-group-sm mb-0">
                            <input name="tanggapan" class="form-control form-control-sm" placeholder="Isi Tanggapan" required>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-danger">Kirim Tanggapan</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
