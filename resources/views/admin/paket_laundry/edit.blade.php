@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit Data Paket Laundry</h4>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Form Edit Paket Laundry
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="pd-20 card-box mb-30">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Form Edit Data Paket Laundry</h4>
                <p class="mb-30">Silahkan ubah data yang diperlukan</p>
            </div>
        </div>

        <form action="{{ route('paket_laundry.update', $paket_laundry->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">ID</label>
                <div class="col-sm-12 col-md-10">
                    <input type="text"
                           name="id"
                           class="form-control"
                           value="{{ old('id', $paket_laundry->id) }}"
                           readonly>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nama Paket</label>
                <div class="col-sm-12 col-md-10">
                    <input type="text"
                           name="nama_paket"
                           class="form-control"
                           value="{{ old('nama_paket', $paket_laundry->nama_paket) }}">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Harga Per Kg</label>
                <div class="col-sm-12 col-md-10">
                    <input type="number"
                           name="harga_perkg"
                           class="form-control"
                           value="{{ old('harga_perkg', $paket_laundry->harga_perkg) }}">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Estimasi Hari</label>
                <div class="col-sm-12 col-md-10">
                    <input type="number"
                           name="estimasi_hari"
                           class="form-control"
                           value="{{ old('estimasi_hari', $paket_laundry->estimasi_hari) }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Data
            </button>

        </form>

    </div>
</div>

@endsection