@extends('layouts.layoutadmin')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Edit Profile</h3>
                        <a href="{{ route('profile.index') }}" class="btn float-right btn-outline-warning btn-md">
                            <i class="fa fa-undo"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="card-tabs">
                                    <div class="card-header p-0 pt-1 border-bottom-0">
                                        <ul class="nav nav-tabs" id="profile-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-toggle="pill"
                                                    href="#tab-detail" role="tab">Detail Profile</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" data-toggle="pill"
                                                    href="#tab-password" role="tab">Ganti Password</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content">

                                            {{-- Tab Detail Profile --}}
                                            <div class="tab-pane fade show active" id="tab-detail" role="tabpanel">
                                                @if($errors->any())
                                                    <div class="alert alert-danger">
                                                        <ul class="mb-0">
                                                            @foreach($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                <form action="{{ route('profile.update') }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="nik">NIK</label>
                                                                <input type="text" name="nik" id="nik"
                                                                    class="form-control @error('nik') is-invalid @enderror"
                                                                    value="{{ old('nik', $user?->nik) }}"
                                                                    placeholder="Contoh : 320717XXXXXXX">
                                                                @error('nik')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Nama</label>
                                                                <input type="text" name="name" id="name"
                                                                    class="form-control @error('name') is-invalid @enderror"
                                                                    value="{{ old('name', $user?->name) }}"
                                                                    placeholder="Nama Lengkap">
                                                                @error('name')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                                                    <select name="jenis_kelamin" id="jenis_kelamin"
                                                                        class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                                                    <option value="Laki-laki" {{ old('jenis_kelamin', $user?->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                                    <option value="Perempuan" {{ old('jenis_kelamin', $user?->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                                </select>
                                                                @error('jenis_kelamin')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="no_telp">No Telepon</label>
                                                                <input type="text" name="no_telp" id="no_telp"
                                                                    class="form-control @error('no_telp') is-invalid @enderror"
                                                                    value="{{ old('no_telp', $user?->no_telp) }}"
                                                                    placeholder="contoh : +6281234567890">
                                                                @error('no_telp')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="alamat">Alamat</label>
                                                                <textarea name="alamat" id="alamat" rows="4"
                                                                    class="form-control @error('alamat') is-invalid @enderror"
                                                                    placeholder="Alamat Lengkap">{{ old('alamat', $user?->alamat) }}</textarea>
                                                                @error('alamat')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="email">Email</label>
                                                                <input type="email" name="email" id="email"
                                                                    class="form-control @error('email') is-invalid @enderror"
                                                                    value="{{ old('email', $user?->email) }}"
                                                                    placeholder="contoh : apm@gmail.com">
                                                                @error('email')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-success btn-md">
                                                        <i class="fa fa-save"></i> Simpan
                                                    </button>
                                                </form>
                                            </div>

                                            {{-- Tab Ganti Password --}}
                                            <div class="tab-pane fade" id="tab-password" role="tabpanel">
                                                <form action="{{ route('profile.updatePassword') }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="col-md-6 px-0">
                                                        <div class="form-group">
                                                            <label for="password">Password Baru</label>
                                                            <input type="password" name="password" id="password"
                                                                class="form-control @error('password') is-invalid @enderror">
                                                            @error('password')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="password_confirmation">Konfirmasi Password</label>
                                                            <input type="password" name="password_confirmation"
                                                                id="password_confirmation" class="form-control">
                                                        </div>
                                                        <button type="submit" class="btn btn-success btn-md">
                                                            <i class="fa fa-save"></i> Ubah Password
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
