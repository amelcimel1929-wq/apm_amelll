@extends('layouts.layoutusers')

@section('contentuser')

<section class="inner-page">
    <div class="container table-responsive">

```
    <a href="{{ route('pengaduanku.index') }}"
       class="btn btn-warning btn-md">
        Kembali
    </a>

    <hr>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">

            <form action="{{ route('pengaduanku.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group mt-3">
                    <label>Kategori Pengaduan</label>

                    <select name="kategory_id" class="form-control">
                        <option value="">
                            -- Pilih Kategori --
                        </option>

                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label>Isi Pengaduan</label>

                    <textarea
                        name="isi_laporan"
                        class="form-control"
                        rows="8">{{ old('isi_laporan') }}</textarea>
                </div>

                <div class="form-group mt-3">
                    <label>Lampiran Foto Pengaduan</label>

                    <input
                        type="file"
                        name="filePengaduan"
                        class="form-control">
                </div>

                <div class="form-group mt-3">
                    <button type="submit"
                            class="btn btn-success btn-md">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
```

</section>

@endsection
