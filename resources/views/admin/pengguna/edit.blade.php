@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
	<div class="page-header">
		<div class="row">
			<div class="col-md-6 col-sm-12">
				<div class="title">
					<h4>Edit Data Pengguna</h4>
				</div>
				<nav aria-label="breadcrumb" role="navigation">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
						<li class="breadcrumb-item active" aria-current="page">Form Edit Data Pengguna</li>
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
				<h4 class="text-blue h4">Form Edit Data Pengguna</h4>
				<p class="mb-30">Silahkan ubah data berikut</p>
			</div>
		</div>

		<form action="{{ route('pengguna.update', $pengguna->id_pengguna) }}" method="POST">
			@csrf
            @method('PUT')

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">ID Pengguna</label>
				<div class="col-sm-12 col-md-10">
					<input type="text"
						   name="id_pengguna"
						   class="form-control"
						   value="{{ old('id_pengguna', $pengguna->id_pengguna) }}"
						   readonly>
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Nama</label>
				<div class="col-sm-12 col-md-10">
					<input type="text"
						   name="nama"
						   class="form-control"
						   value="{{ old('nama', $pengguna->nama) }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Email</label>
				<div class="col-sm-12 col-md-10">
					<input type="email"
						   name="email"
						   class="form-control"
						   value="{{ old('email', $pengguna->email) }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Password</label>
				<div class="col-sm-12 col-md-10">
					<input type="text"
						   name="password"
						   class="form-control"
						   value="{{ old('password', $pengguna->password) }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Role</label>
				<div class="col-sm-12 col-md-10">
					<select name="role" class="form-control">
						<option value="admin" {{ $pengguna->role == 'admin' ? 'selected' : '' }}>
							Admin
						</option>
						<option value="kasir" {{ $pengguna->role == 'kasir' ? 'selected' : '' }}>
							Kasir
						</option>
					</select>
				</div>
			</div>

			<button type="submit" class="btn btn-primary">
				Update Data
			</button>
		</form>
	</div>
</div>
@endsection