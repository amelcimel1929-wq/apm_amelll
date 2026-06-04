@extends('layouts.layoutusers')

@section('contentuser')

<section class="inner-page">
    <div class="container">

        <a href="{{ route('pengaduanku.create') }}" class="btn btn-success btn-md">
            <i class="bi bi-plus-circle"></i> Buat Pengaduan
        </a>

        <hr>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tgl Pengaduan</th>
                        <th>Kategori</th>
                        <th>Isi Laporan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tgl_pengaduan)->format('d M Y') }}</td>
                        <td>{{ $item->kategory->nama_kategori ?? '-' }}</td>
                        <td>{{ Str::limit($item->isi_laporan, 60) }}</td>
                        <td>
                            @php $s = strtolower($item->status) @endphp
                            @if($s === 'new')
                                <span class="badge bg-primary">New</span>
                            @elseif($s === 'proses')
                                <span class="badge bg-warning text-dark">Proses</span>
                            @elseif($s === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pengaduanku.show', $item->id) }}"
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada pengaduan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</section>

@endsection
