@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>FORM INPUT PENGGUNA</h4>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Form Pengguna</li>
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
                <h4 class="text-blue h4">Form Input Pengguna</h4>
                <p class="mb-30">Silahkan diisi</p>
            </div>
        </div>

        <form action="{{ route('pengguna.store') }}" method="POST">
            @csrf

            <div class="form-group row">
                <label class="col-md-2">ID Pengguna</label>
                <div class="col-md-10">
                    <input name="id_pengguna"
                           class="form-control"
                           value="{{ old('id_pengguna') }}"
                           type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Nama</label>
                <div class="col-md-10">
                    <input name="nama"
                           class="form-control"
                           value="{{ old('nama') }}"
                           type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Email</label>
                <div class="col-md-10">
                    <input name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           type="email">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Password</label>
                <div class="col-md-10">
                    <input name="password"
                           class="form-control"
                           value="{{ old('password') }}"
                           type="password">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Role</label>
                <div class="col-md-10">
                    <select name="role" class="form-control">
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                    </select>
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