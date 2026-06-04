@extends('layouts.layoutadmin')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card bg-light">
                    <div class="card-header text-muted border-bottom-0">
                        NIK : {{ $user?->nik ?? '-' }}
                    </div>
                    <div class="card-body pt-0">
                        <div class="row">
                            <div class="col-7">
                                <h2 class="lead"><b>{{ $user?->name ?? '-' }}</b></h2>
                                <p class="text-muted text-sm"><b>Jenis Kelamin : </b> {{ $user?->jenis_kelamin ?? '-' }}</p>
                                <ul class="ml-4 mb-0 fa-ul text-muted">
                                    <li class="small">
                                        <span class="fa-li"><i class="fas fa-lg fa-building"></i></span>
                                        Alamat : {{ $user?->alamat ?? '-' }}
                                    </li>
                                    <li class="small">
                                        <span class="fa-li"><i class="fas fa-lg fa-phone"></i></span>
                                        Phone : {{ $user?->no_telp ?? '-' }}
                                    </li>
                                    <li class="small">
                                        <span class="fa-li"><i class="fas fa-lg fa-envelope"></i></span>
                                        Email : {{ $user?->email ?? '-' }}
                                    </li>
                                    <li class="small">
                                        <span class="fa-li"><i class="fas fa-lg fa-briefcase"></i></span>
                                        Jabatan : {{ ucfirst($user?->role ?? '-') }}
                                    </li>
                                </ul>
                            </div>
                            <div class="col-5 text-center">
                                <img src="/dist/img/avatar5.png" alt="avatar" class="img-circle img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="text-right">
                            <a href="{{ route('profile.detail') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-user"></i> Ubah Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
