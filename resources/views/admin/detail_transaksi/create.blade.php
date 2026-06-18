@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>FORM INPUT DETAIL TRANSAKSI</h4>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Form Detail Transaksi</li>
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
                <h4 class="text-blue h4">Form Input Detail Transaksi</h4>
                <p class="mb-30">Silahkan diisi</p>
            </div>
        </div>

        <form action="{{ route('detail_transaksi.store') }}" method="POST">
            @csrf

            <div class="form-group row">
                <label class="col-md-2">ID Transaksi</label>
                <div class="col-md-10">
                    <input name="id_transaksi"
                           class="form-control"
                           value="{{ old('id_transaksi') }}"
                           type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">ID Paket</label>
                <div class="col-md-10">
                    <input name="id_paket"
                           class="form-control"
                           value="{{ old('id_paket') }}"
                           type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Qty</label>
                <div class="col-md-10">
                    <input name="qty"
                           class="form-control"
                           value="{{ old('qty') }}"
                           type="number">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Subtotal</label>
                <div class="col-md-10">
                    <input name="subtotal"
                           class="form-control"
                           value="{{ old('subtotal') }}"
                           type="number">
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