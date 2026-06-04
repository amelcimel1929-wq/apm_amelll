@extends('layouts.layoutusers')

@section('contentuser')

<section class="inner-page">
    <div class="container table-responsive">

        <a href="{{ route('pengaduanku.create') }}"
           class="btn btn-success btn-md">
            Buat Pengaduan
        </a>

        <hr>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Kategori</th>
                    <th>Isi Laporan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pengaduans as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->kategory->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        {{ $item->isi_laporan }}
                    </td>

                    <td>
                        {{ $item->status }}
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada pengaduan
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</section>

@endsection