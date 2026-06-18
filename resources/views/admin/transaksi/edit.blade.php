@extends('layouts.admin')

@section('content')
<div class="min-height-200px">

    <div class="page-header">
        <div class="row">
            <div class="col-md-6">
                <div class="title">
                    <h4>Edit Data Transaksi</h4>
                </div>

                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Edit Transaksi
                    </li>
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
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="clearfix mb-4">
            <h4 class="text-blue h4">
                Form Edit Data Transaksi
            </h4>

            <p>Silahkan ubah data berikut.</p>
        </div>

        <form action="{{ route('transaksi.update',$transaksi->id_transaksi) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- ID TRANSAKSI --}}
            <div class="form-group row">
                <label class="col-md-2">ID Transaksi</label>

                <div class="col-md-10">
                    <input
                        type="text"
                        name="id_transaksi"
                        class="form-control"
                        value="{{ old('id_transaksi',$transaksi->id_transaksi) }}"
                        readonly>
                </div>
            </div>

            {{-- PAKET --}}
            <div class="form-group row">
                <label class="col-md-2">Paket Laundry</label>

                <div class="col-md-10">

                    <select name="id_paket" class="form-control">

                        @foreach($paket as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ old('id_paket') == $item->id ? 'selected' : '' }}>

                                {{ $item->nama_paket }}

                            </option>

                        @endforeach

                    </select>

                </div>
            </div>

            {{-- TANGGAL MASUK --}}
            <div class="form-group row">
                <label class="col-md-2">Tanggal Masuk</label>

                <div class="col-md-10">
                    <input
                        type="date"
                        name="tanggal_masuk"
                        class="form-control"
                        value="{{ old('tanggal_masuk',$transaksi->tanggal_masuk) }}">
                </div>
            </div>

            {{-- TANGGAL SELESAI --}}
            <div class="form-group row">
                <label class="col-md-2">Tanggal Selesai</label>

                <div class="col-md-10">
                    <input
                        type="date"
                        name="tanggal_selesai"
                        class="form-control"
                        value="{{ old('tanggal_selesai',$transaksi->tanggal_selesai) }}">
                </div>
            </div>

            {{-- BERAT --}}
            <div class="form-group row">
                <label class="col-md-2">Berat (Kg)</label>

                <div class="col-md-10">
                    <input
                        type="number"
                        step="0.01"
                        name="berat"
                        class="form-control"
                        value="{{ old('berat',$transaksi->berat) }}">
                </div>
            </div>

            {{-- TOTAL --}}
            <div class="form-group row">
                <label class="col-md-2">Total Harga</label>

                <div class="col-md-10">
                    <input
                        type="number"
                        name="total_harga"
                        class="form-control"
                        value="{{ old('total_harga',$transaksi->total_harga) }}">
                </div>
            </div>

            {{-- STATUS --}}
            <div class="form-group row">
                <label class="col-md-2">Status</label>

                <div class="col-md-10">

                    <select name="status" class="form-control">

                        <option value="diproses"
                            {{ $transaksi->status=='diproses'?'selected':'' }}>
                            Diproses
                        </option>

                        <option value="dicuci"
                            {{ $transaksi->status=='dicuci'?'selected':'' }}>
                            Dicuci
                        </option>

                        <option value="selesai"
                            {{ $transaksi->status=='selesai'?'selected':'' }}>
                            Selesai
                        </option>

                        <option value="diambil"
                            {{ $transaksi->status=='diambil'?'selected':'' }}>
                            Diambil
                        </option>

                    </select>

                </div>
            </div>

            <button class="btn btn-primary">
                Update Data
            </button>

        </form>

    </div>

</div>
@endsection