@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>FORM INPUT TRANSAKSI</h4>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Form Transaksi</li>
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
                <h4 class="text-blue h4">Form Input Transaksi</h4>
                <p class="mb-30">Silahkan diisi</p>
            </div>
        </div>

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="form-group row">
                <label class="col-md-2">ID Transaksi</label>
                <div class="col-md-10">
                    <input name="id_transaksi"
                        class="form-control"
                        value="{{ $id_transaksi }}"
                        type="text"
                        readonly>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Paket Laundry</label>
                <div class="col-md-10">
                    <select name="id_paket" id="id_paket" class="form-control">
                            @foreach($paket as $item)
                                <option value="{{ $item->id }}"
                                        data-harga="{{ $item->harga_perkg }}">
                                    {{ $item->nama_paket }}
                                </option>
                            @endforeach
                        </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Tanggal Masuk</label>
                <div class="col-md-10">
                    <input name="tanggal_masuk"
                           class="form-control"
                           value="{{ old('tanggal_masuk') }}"
                           type="date">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Tanggal Selesai</label>
                <div class="col-md-10">
                    <input name="tanggal_selesai"
                           class="form-control"
                           value="{{ old('tanggal_selesai') }}"
                           type="date">
                </div>
            </div>

           <div class="form-group row">
                <label class="col-md-2">Berat (Kg)</label>
                <div class="col-md-10">
                    <input name="berat"
                        id="berat"
                        class="form-control"
                        value="{{ old('berat') }}"
                        type="number"
                        step="0.01">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Total Harga</label>
                <div class="col-md-10">
                    <input name="total_harga"
                        id="total_harga"
                        class="form-control"
                        value="{{ old('total_harga') }}"
                        type="number"
                        readonly>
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

</form>

</div>
</div>

<script>
function hitungTotal() {
    let paket = document.getElementById('id_paket');
    let harga = paket.options[paket.selectedIndex].dataset.harga;
    let berat = document.getElementById('berat').value;

    if (berat == "") {
        document.getElementById('total_harga').value = "";
        return;
    }

    document.getElementById('total_harga').value = harga * berat;
}

document.getElementById('id_paket').addEventListener('change', hitungTotal);
document.getElementById('berat').addEventListener('input', hitungTotal);

hitungTotal();
</script>

@endsection