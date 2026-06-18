@extends('layouts.admin')
@section('content')

<div class="card shadow mb-4">
    <div class="card-body">

    <div class="row align-items-center">

        <div class="col-md-4 text-center">
            <img src="{{ asset('asset/img/undraw_posting_photo.svg') }}"
                 alt="Dashboard Image"
                 class="img-fluid"
                 style="max-height:300px;">
        </div>

        <div class="col-md-8">
            <h4 class="font-weight-bold">
                Welcome Back
            </h4>

            <h2 class="text-primary mb-3">
                {{ Auth::user()->name }}
            </h2>

            <p>
                Laundry Easy merupakan sistem informasi yang digunakan untuk
                mengelola data pengguna, pelanggan, paket laundry,
                transaksi, dan detail transaksi secara mudah,
                cepat, dan terorganisir.
            </p>
        </div>

    </div>

</div>

</div>

<!-- Statistik -->

<div class="row">

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                Pelanggan
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                {{ $jumlahPelanggan }}
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                Paket Laundry
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                {{ $jumlahPaket }}
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                Transaksi
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                {{ $jumlahTransaksi }}
            </div>
        </div>
    </div>
</div>

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-danger shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                Detail Transaksi
            </div>

            <div class="h5 mb-0 font-weight-bold text-gray-800">
                {{ $jumlahDetailTransaksi }}
            </div>
        </div>
    </div>
</div>

</div>

<div class="row">

    <!-- Total Pendapatan -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Total Pendapatan
                </div>

                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Rp {{ number_format($jumlahTotalPendapatan,0,',','.') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Harian -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                    Pendapatan Hari Ini
                </div>

                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Rp {{ number_format($jumlahPendapatanHarian,0,',','.') }}
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Menu Cepat -->

<div class="card shadow mb-4">

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">
        Menu Cepat
    </h6>
</div>

<div class="card-body">

    <a href="{{ route('pelanggan.create') }}"
       class="btn btn-primary mr-2 mb-2">
        <i class="fas fa-user-plus"></i>
        Tambah Pelanggan
    </a>

    <a href="{{ route('paket_laundry.create') }}"
       class="btn btn-success mr-2 mb-2">
        <i class="fas fa-box"></i>
        Tambah Paket
    </a>

    <a href="{{ route('transaksi.create') }}"
       class="btn btn-warning mb-2">
        <i class="fas fa-receipt"></i>
        Tambah Transaksi
    </a>

</div>

</div>

<!-- Informasi Sistem -->

<div class="card shadow mb-4">

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">
        Informasi Sistem Laundry Easy
    </h6>
</div>

<div class="card-body">

    <ul>
        <li>Mengelola Data Pelanggan</li>
        <li>Mengelola Data Paket Laundry</li>
        <li>Mengelola Data Transaksi</li>
        <li>Mengelola Data Detail Transaksi</li>
        <li>Mengelola Data Total Pendapatan</li>
        <li>Mengelola Data Pendapatan Harian</li>
    </ul>

</div>

</div>

<!-- Transaksi Terbaru -->

<div class="card shadow mb-4">

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">
        Transaksi Terbaru
    </h6>
</div>

<div class="card-body">

    <div class="table-responsive">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>ID Paket</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

           <tbody>

@if($detailTerbaru->count() > 0)

    @foreach($detailTerbaru as $detail)

    <tr>
        <td>{{ $detail->id_transaksi }}</td>
        <td>{{ $detail->id_paket }}</td>
        <td>{{ $detail->qty }}</td>
        <td>Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
    </tr>

    @endforeach

@else

    <tr>
        <td colspan="4" class="text-center">
            Belum ada data transaksi
        </td>
    </tr>

@endif

</tbody>

        </table>

    </div>

</div>

</div>

@endsection
