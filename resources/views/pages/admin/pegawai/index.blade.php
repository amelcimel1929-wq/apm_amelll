@extends('layouts.layoutadmin')
@section('content')
          <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Pegawai</h3>
                                <a href="/pegawai/create" class="btn float-right btn-outline-secondary btn-md">
                                    <li class="fa fa-plus"></li> Add Data Pegawai
                                </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NIK</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($dataPegawai as $pegawai)
                                     <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $pegawai->nik }}</td>
                                            <td>{{ $pegawai->name }}</td>
                                            <td>{{ $pegawai->role }}</td>
                                            <td>
                                        <a href="{{ route('pegawai.edit', $pegawai->id) }}"
                                        class="btn btn-warning btn-xs">
                                        <li class="fa fa-edit"></li>
                                        </a>
                                        </td>
                                        </tr>
                                        @empty
                                        <tr>
                                    <td colspan="5" class="text-center">
                                          Data Pegawai Belum Ada
                                     </td>
                                    </tr>
                                        @endforelse
                                     </tbody>
                                </table>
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
