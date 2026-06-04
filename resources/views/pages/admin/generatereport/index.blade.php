@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">

        {{-- Laporan Periode --}}
        <div class="col-md-6 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Laporan Periode</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('generatereport.periode') }}" method="GET" target="_blank">
                        <div class="form form-group">
                            <label>Pilih Bulan</label>
                            <select name="bulan" class="form form-control" required>
                                <option value="">-- Pilih Bulan --</option>
                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bln)
                                    <option value="{{ $i + 1 }}">{{ $bln }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form form-group mt-2">
                            <label>Pilih Tahun</label>
                            <select name="tahun" class="form form-control" required>
                                <option value="">-- Pilih Tahun --</option>
                                @foreach($tahuns as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form form-group mt-2">
                            <label>Pilih Status</label>
                            <select name="status" class="form form-control">
                                <option value="">-- Semua Status --</option>
                                <option value="new">New</option>
                                <option value="proses">Proses</option>
                                <option value="selesai">Selesai</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="form form-group mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-print"></i> Cetak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Laporan Rekap --}}
        <div class="col-md-6 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Laporan Rekap Periode</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('generatereport.rekap') }}" method="GET" target="_blank">
                        <div class="form form-group">
                            <label>Pilih Bulan</label>
                            <select name="bulan" class="form form-control" required>
                                <option value="">-- Pilih Bulan --</option>
                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bln)
                                    <option value="{{ $i + 1 }}">{{ $bln }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form form-group mt-2">
                            <label>Pilih Tahun</label>
                            <select name="tahun" class="form form-control" required>
                                <option value="">-- Pilih Tahun --</option>
                                @foreach($tahuns as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form form-group mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-print"></i> Cetak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
