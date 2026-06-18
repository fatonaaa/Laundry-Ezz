@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit Data Detail Transaksi</h4>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Form Edit Detail Transaksi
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
                <h4 class="text-blue h4">Form Edit Data Detail Transaksi</h4>
                <p class="mb-30">Silahkan ubah data yang diperlukan</p>
            </div>
        </div>

        <form action="{{ route('detail_transaksi.update', $detail_transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">ID</label>
                <div class="col-sm-12 col-md-10">
                    <input type="text"
                           name="id"
                           class="form-control"
                           value="{{ old('id', $detail_transaksi->id) }}"
                           readonly>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">ID Transaksi</label>
                <div class="col-sm-12 col-md-10">
                    <input type="text"
                           name="id_transaksi"
                           class="form-control"
                           value="{{ old('id_transaksi', $detail_transaksi->id_transaksi) }}">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">ID Paket</label>
                <div class="col-sm-12 col-md-10">
                    <input type="text"
                           name="id_paket"
                           class="form-control"
                           value="{{ old('id_paket', $detail_transaksi->id_paket) }}">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Qty</label>
                <div class="col-sm-12 col-md-10">
                    <input type="number"
                           name="qty"
                           class="form-control"
                           value="{{ old('qty', $detail_transaksi->qty) }}">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Subtotal</label>
                <div class="col-sm-12 col-md-10">
                    <input type="number"
                           name="subtotal"
                           class="form-control"
                           value="{{ old('subtotal', $detail_transaksi->subtotal) }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Data
            </button>

        </form>

    </div>
</div>

@endsection