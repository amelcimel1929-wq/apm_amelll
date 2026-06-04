@extends('layouts.layoutadmin')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Edit Data Masyarakat</h3>
                        <a href="{{ route('masyarakat.index') }}" class="btn float-right btn-outline-warning btn-md">
                            <li class="fa fa-undo"></li> Kembali
                        </a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('masyarakat.update', $dataMasyarakat->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form form-group">
                                    <label for="textNik">NIK</label>
                                    <input type="text" name="textNik" id="textNik" class="form form-control"
                                        placeholder="Contoh : 320717XXXXXXX"
                                        value="{{ old('textNik', $dataMasyarakat->nik) }}">
                                </div>
                                <div class="form form-group">
                                    <label for="textNama">Nama</label>
                                    <input type="text" name="textNama" id="textNama" class="form form-control"
                                        placeholder="Nama Lengkap"
                                        value="{{ old('textNama', $dataMasyarakat->name) }}">
                                </div>
                                <div class="form form-group">
                                    <label for="selectJenisKelamin">Jenis Kelamin</label>
                                    <select name="selectJenisKelamin" id="selectJenisKelamin" class="form form-control">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki" {{ old('selectJenisKelamin', $dataMasyarakat->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('selectJenisKelamin', $dataMasyarakat->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                    