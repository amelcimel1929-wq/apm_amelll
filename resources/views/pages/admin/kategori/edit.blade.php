@extends('layouts.layoutadmin')
@section('content')
           <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Kategori</h3>
                                <a href="{{ route('kategori.index') }}" class="btn float-right btn-warning btn-md">
                                    <i class="fa fa-undo"></i> kembali
                                </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="col-md-6">
                                    <form action="{{ route('kategori.update', $dataKategori->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="form form-group">
                                            <label for="nama_kategori">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" id="nama_kategori" class="form form-control @error('nama_kategori') is-invalid @enderror" value="{{ old('nama_kategori', $dataKategori->nama_kategori) }}">
                                            @error('nama_kategori')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form form-group">
                                            <label for="deskripsi">Deskripsi</label>
                                            <input type="text" name="deskripsi" id="deskripsi" class="form form-control @error('deskripsi') is-invalid @enderror" value="{{ old('deskripsi', $dataKategori->deskripsi) }}">
                                            @error('deskripsi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form form-group">
                                            <button type="submit" class="btn btn-success btn-md"><i class="fa fa-save"></i> Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </section>
@endsection
