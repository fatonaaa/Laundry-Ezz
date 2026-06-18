@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Transaksi</h4>
                </div>

                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Transaksi
                    </li>
                </ol>
            </div>

            <div class="col-md-6 col-sm-12 text-right">
                <a class="btn btn-primary"
                    href="{{ route('transaksi.create') }}">
                    Tambah Data Transaksi
                </a>
            </div>
        </div>
    </div>

    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Data Transaksi</h4>
        </div>

        <div class="pb-20">

            @if(session('success'))
                <div class="alert alert-success mx-3">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Selesai</th>
                    <th>Berat</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
                </thead>

                <tbody>

                @foreach($transaksi as $index => $data)

                <tr>

                    <td>{{ $index+1 }}</td>
                    <td>{{ $data->id_transaksi }}</td>
                    <td>{{ $data->tanggal_masuk }}</td>
                    <td>{{ $data->tanggal_selesai }}</td>
                    <td>{{ $data->berat }} Kg</td>
                    <td>Rp {{ number_format($data->total_harga,0,',','.') }}</td>

                    <td>
                        @if($data->status == 'proses')

                            <span class="badge badge-warning">
                                Proses
                            </span>

                        @else

                            <span class="badge badge-success">
                                Sudah Diambil
                            </span>

                        @endif
                    </td>

                    <td>

                        @if($data->status == 'proses')

                        <form action="{{ route('transaksi.ambil',$data->id_transaksi) }}"
                              method="POST"
                              style="display:inline">

                            @csrf
                            @method('PUT')

                            <button
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Laundry sudah diambil?')">

                                <i class="fa fa-check"></i>

                            </button>

                        </form>

                        @else

                        <button class="btn btn-success btn-sm" disabled>
                            <i class="fa fa-check"></i>
                        </button>

                        @endif

                        <form action="{{ route('transaksi.destroy',$data->id_transaksi) }}"
                              method="POST"
                              style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button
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