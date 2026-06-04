@extends('layouts.layoutusers')
@section('contentuser')
<section>
    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-3 text-center mb-4">
                <div class="d-flex flex-column align-items-center">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center mb-3"
                         style="width:100px;height:100px;">
                        <i class="bi bi-person-fill text-white" style="font-size:3rem;"></i>
                    </div>
                    <h5 class="fw-semibold mb-0">{{ $user->name }}</h5>
                    <small class="text-muted">{{ $user->email }}</small>
                    <span class="badge bg-success mt-2">{{ ucfirst($user->role) }}</span>
                </div>
            </div>

            <div class="col-lg-9">
                <ul class="nav nav-tabs" id="profileTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ session('active_tab') !== 'password' ? 'active' : '' }}"
                                id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil"
                                type="button" role="tab">
                            <i class="bi bi-person-lines-fill me-1"></i> Profil
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ session('active_tab') === 'password' ? 'active' : '' }}"
                                id="password-tab" data-bs-toggle="tab" data-bs-target="#password"
                                type="button" role="tab">
                            <i class="bi bi-shield-lock-fill me-1"></i> Ubah Password
                        </button>
                    </li>
                </ul>

                <div class="tab-content border border-top-0 rounded-bottom p-4" id="profileTabContent">

                    {{-- Tab Profil --}}
                    <div class="tab-pane fade {{ session('active_tab') !== 'password' ? 'show active' : '' }}"
                         id="profil" role="tabpanel">
                        <form action="{{ route('profileuser.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">NIK</label>
                                        <input type="text" name="textNik"
                                               class="form-control @error('textNik') is-invalid @enderror"
                                               value="{{ old('textNik', $user->nik) }}">
                                        @error('textNik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="textNama"
                                               class="form-control @error('textNama') is-invalid @enderror"
                                               value="{{ old('textNama', $user->name) }}">
                                        @error('textNama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Kelamin</label>
                                        <select name="selectJenisKelamin"
                                                class="form-select @error('selectJenisKelamin') is-invalid @enderror">
                                            <option value="Laki-laki"
                                                {{ old('selectJenisKelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                                Laki-laki
                                            </option>
                                            <option value="Perempuan"
                                                {{ old('selectJenisKelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                                Perempuan
                                            </option>
                                        </select>
                                        @error('selectJenisKelamin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Telepon</label>
                                        <input type="text" name="textNomorTelepon"
                                               class="form-control @error('textNomorTelepon') is-invalid @enderror"
                                               value="{{ old('textNomorTelepon', $user->no_telp) }}">
                                        @error('textNomorTelepon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea name="textAlamat" rows="4"
                                                  class="form-control @error('textAlamat') is-invalid @enderror">{{ old('textAlamat', $user->alamat) }}</textarea>
                                        @error('textAlamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="textEmail"
                                               class="form-control @error('textEmail') is-invalid @enderror"
                                               value="{{ old('textEmail', $user->email) }}">
                                        @error('textEmail')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Tab Ubah Password --}}
                    <div class="tab-pane fade {{ session('active_tab') === 'password' ? 'show active' : '' }}"
                         id="password" role="tabpanel">
                        <form action="{{ route('profileuser.updatePassword') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div style="max-width:400px;">
                                <div class="mb-3">
                                    <label class="form-label">Password Saat Ini</label>
                                    <input type="password" name="currentPassword"
                                           class="form-control @error('currentPassword') is-invalid @enderror">
                                    @error('currentPassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="textPassword"
                                           class="form-control @error('textPassword') is-invalid @enderror">
                                    @error('textPassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="textPassword_confirmation" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-shield-check me-1"></i> Perbarui Password
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
