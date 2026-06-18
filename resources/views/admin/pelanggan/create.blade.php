@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>FORM INPUT PELANGGAN</h4>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Form Pelanggan</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="pd-20 card-box mb-30">

        <!-- ✅ NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ✅ ERROR VALIDASI -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Form Input Pelanggan</h4>
                <p class="mb-30">Silahkan diisi</p>
            </div>
        </div>

        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf

            <div class="form-group row">
                <label class="col-md-2">ID Pelanggan</label>
                <div class="col-md-10">
                    <input name="id_pelanggan" class="form-control"
                           value="{{ old('id_pelanggan') }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Nama Pelanggan</label>
                <div class="col-md-10">
                    <input name="nama_pelanggan" class="form-control"
                           value="{{ old('nama_pelanggan') }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">No HP</label>
                <div class="col-md-10">
                    <input name="no_hp" class="form-control"
                           value="{{ old('no_hp') }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Alamat</label>
                <div class="col-md-10">
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="text-left mt-3">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>

        </form>

    </div>
</div>

@endsection