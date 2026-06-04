@extends('layouts.layoutusers')

@section('contentuser')

<section class="inner-page">
    <div class="container py-3">

        <a href="{{ route('pengaduanku.index') }}" class="btn btn-warning btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Info Pengaduan --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Pengaduan</h5>
                @php $s = strtolower($pengaduan->status) @endphp
                @if($s === 'new')
                    <span class="badge bg-primary fs-6">New</span>
                @elseif($s === 'proses')
                    <span class="badge bg-warning text-dark fs-6">Proses</span>
                @elseif($s === 'selesai')
                    <span class="badge bg-success fs-6">Selesai</span>
                @else
                    <span class="badge bg-danger fs-6">Ditolak</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="40%">Kategori</th>
                                <td>: {{ $pengaduan->kategory->nama_kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pengaduan</th>
                                <td>: {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->isoFormat('D MMMM Y') }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Tanggapan</th>
                                <td>: {{ $pengaduan->tanggapans->count() }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <h6 class="fw-semibold">Isi Laporan</h6>
                <p>{{ $pengaduan->isi_laporan }}</p>

                @if($pengaduan->foto)
                <div class="mt-3">
                    <h6 class="fw-semibold">Foto Lampiran</h6>
                    <img src="{{ Storage::url($pengaduan->foto) }}"
                         alt="Foto Pengaduan"
                         class="img-fluid rounded"
                         style="max-height: 350px;">
                </div>
                @endif
            </div>
        </div>

        {{-- Tanggapan dari Admin/Petugas --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-chat-left-text"></i>
                    Tanggapan ({{ $pengaduan->tanggapans->count() }})
                </h5>
            </div>
            <div class="card-body">
                @forelse($pengaduan->tanggapans as $t)
                <div class="d-flex gap-3 mb-4">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>{{ $t->user->name ?? 'Petugas' }}</strong>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($t->tgl_tanggapan)->isoFormat('D MMMM Y') }}
                            </small>
                        </div>
                        <p class="mb-0 mt-1">{{ $t->tanggapan }}</p>
                    </div>
                </div>
                @if(!$loop->last)
                    <hr class="my-2">
                @endif
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-chat-left-dots" style="font-size:2rem;"></i>
                    <p class="mt-2">Belum ada tanggapan dari petugas.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</section>

@endsection
