@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Paket Laundry</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Paket Laundry
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="col-md-6 col-sm-12 text-right">
                <a class="btn btn-primary"
                   href="{{ route('paket_laundry.create') }}">
                    Tambah Data Paket Laundry
                </a>
            </div>
        </div>
    </div>

    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Data Paket Laundry</h4>
        </div>

        <div class="pb-20">

            @if(session('success'))
                <div class="alert alert-success mx-3">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Nama Paket</th>
                        <th>Harga / Kg</th>
                        <th>Estimasi Hari</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($paket_laundry as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->id }}</td>
                        <td>{{ $data->nama_paket }}</td>
                        <td>Rp {{ number_format($data->harga_perkg, 0, ',', '.') }}</td>
                        <td>{{ $data->estimasi_hari }} Hari</td>

                        <td>
                            <a href="{{ route('paket_laundry.edit', $data->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('paket_laundry.destroy', $data->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

@endsection