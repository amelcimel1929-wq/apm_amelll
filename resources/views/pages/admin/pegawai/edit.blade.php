@extends('layouts.layoutadmin')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-12">

```
        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Form Edit Data Pegawai</h3>

                <a href="{{ route('pegawai.index') }}"
                    class="btn float-right btn-outline-warning btn-md">
                    <i class="fa fa-undo"></i> Kembali
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pegawai.update', $dataPegawai->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>NIK</label>
                                <input type="text"
                                    name="textNik"
                                    class="form-control"
                                    value="{{ old('textNik', $dataPegawai->nik) }}">
                            </div>

                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text"
                                    name="textNama"
                                    class="form-control"
                                    value="{{ old('textNama', $dataPegawai->name) }}">
                            </div>

                            <div class="form-group">
                                <label>Jenis Kelamin</label>

                                <select name="selectJenisKelamin"
                                    class="form-control">

                                    <option value="">-- Pilih Jenis Kelamin --</option>

                                    <option value="Laki-laki"
                                        {{ old('selectJenisKelamin', $dataPegawai->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>

                                    <option value="Perempuan"
                                        {{ old('selectJenisKelamin', $dataPegawai->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label>No Telepon</label>

                                <input type="text"
                                    name="textNoTelp"
                                    class="form-control"
                                    value="{{ old('textNoTelp', $dataPegawai->no_telp) }}">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Alamat</label>

                                <textarea name="textAlamat"
                                    rows="3"
                                    class="form-control">{{ old('textAlamat', $dataPegawai->alamat) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Jabatan</label>

                                <select name="selectJabatan"
                                    class="form-control">

                                    <option value="">-- Pilih Jabatan --</option>

                                    <option value="admin"
                                        {{ old('selectJabatan', $dataPegawai->role) == 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>

                                    <option value="petugas"
                                        {{ old('selectJabatan', $dataPegawai->role) == 'petugas' ? 'selected' : '' }}>
                                        Petugas
                                    </option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label>Email</label>

                                <input type="email"
                                    name="textEmail"
                                    class="form-control"
                                    value="{{ old('textEmail', $dataPegawai->email) }}">
                            </div>

                            <div class="form-group">
                                <label>Password Baru</label>

                                <input type="password"
                                    name="textPassword"
                                    class="form-control">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti password
                                </small>
                            </div>

                        </div>

                        <div class="col-md-12">

                            <button type="submit"
                                class="btn btn-success float-right">

                                <i class="fa fa-save"></i>
                                Simpan Perubahan

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>
</div>
```

</section>
@endsection
