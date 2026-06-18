@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Pelanggan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Pelanggan</li>
                    </ol>
                </nav>
            </div>

            <div class="col-md-6 col-sm-12 text-right">
                <div class="dropdown">
                    <a class="btn btn-primary" href="{{ route('pelanggan.create') }}">
                        Tambah Data Pelanggan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Table start -->
    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Data Pelanggan</h4>
        </div>

        <div class="pb-20">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pelanggan</th>
                        <th>Nama Pelanggan</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pelanggan as $index => $data)
                    <tr>   
                        <td class="table-plus">{{ $index + 1 }}</td>
                        <td>{{ $data->id_pelanggan }}</td>
                        <td>{{ $data->nama_pelanggan }}</td>
                        <td>{{ $data->no_hp }}</td>
                        <td>{{ $data->alamat }}</td>

                        <td>
                            <a href="{{ route('pelanggan.edit', $data->id_pelanggan) }}"
                               class="btn btn-warning btn-sm"
                               title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('pelanggan.destroy', $data->id_pelanggan) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')"
                                        title="Hapus">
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
    <!-- Table End -->
</div>
@endsection