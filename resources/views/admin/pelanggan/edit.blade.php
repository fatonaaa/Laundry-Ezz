@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
	<div class="page-header">
		<div class="row">
			<div class="col-md-6 col-sm-12">
				<div class="title">
					<h4>Edit Data Pelanggan</h4>
				</div>
				<nav aria-label="breadcrumb" role="navigation">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
						<li class="breadcrumb-item active" aria-current="page">Form Edit Data Pelanggan</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>

	<div class="pd-20 card-box mb-30">

		{{-- Notifikasi sukses --}}
		@if(session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
		@endif

		{{-- Error validasi --}}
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
				<h4 class="text-blue h4">Form Edit Data Pelanggan</h4>
				<p class="mb-30">Silahkan ubah data berikut</p>
			</div>
		</div>

		<form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
			@csrf
            @method('PUT')

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">ID Pelanggan</label>
				<div class="col-sm-12 col-md-10">
					<input type="text"
						   name="id_pelanggan"
						   class="form-control"
						   value="{{ old('id_pelanggan', $pelanggan->id_pelanggan) }}"
						   readonly>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Nama Pelanggan</label>
				<div class="col-sm-12 col-md-10">
					<input type="text"
						   name="nama_pelanggan"
						   class="form-control"
						   value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">No HP</label>
				<div class="col-sm-12 col-md-10">
					<input type="text"
						   name="no_hp"
						   class="form-control"
						   value="{{ old('no_hp', $pelanggan->no_hp) }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Alamat</label>
				<div class="col-sm-12 col-md-10">
					<textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
				</div>
			</div>

			<button type="submit" class="btn btn-primary">
				Update Data
			</button>
		</form>
	</div>
</div>
@endsection