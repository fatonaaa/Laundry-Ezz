@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>FORM INPUT PAKET LAUNDRY</h4>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Form Paket Laundry</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="pd-20 card-box mb-30">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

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
                <h4 class="text-blue h4">Form Input Paket Laundry</h4>
                <p class="mb-30">Silahkan diisi</p>
            </div>
        </div>

        <form action="{{ route('paket_laundry.store') }}" method="POST">
            @csrf

            <div class="form-group row">
                <label class="col-md-2">ID</label>
                <div class="col-md-10">
                    <input name="id" class="form-control"
                           value="{{ old('id') }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Nama Paket</label>
                <div class="col-md-10">
                    <input name="nama_paket" class="form-control"
                           value="{{ old('nama_paket') }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Harga Per Kg</label>
                <div class="col-md-10">
                    <input name="harga_perkg" class="form-control"
                           value="{{ old('harga_perkg') }}" type="number">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Estimasi Hari</label>
                <div class="col-md-10">
                    <input name="estimasi_hari" class="form-control"
                           value="{{ old('estimasi_hari') }}" type="number">
                </div>
            </div>

            <div class="text-left mt-3">
                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>
            </div>

        </form>

    </div>
</div>

@endsection