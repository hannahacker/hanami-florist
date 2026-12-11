@extends('layout.admin')

@section('title', 'Detail Transaksi')
@section('subtitle', 'Informasi lengkap transaksi penjualan')

@section('content')
<div class="text-start">
    <h4 class="mb-3">Informasi Pembeli</h4>
    <table class="table table-borderless" style="max-width: 560px;">
        <tr>
            <th style="width: 160px;">ID Transaksi</th>
            <td>{{ $transaksi->id }}</td>
        </tr>
        <tr>
            <th>Nama Pembeli</th>
            <td>{{ $transaksi->nama_pembeli }}</td>
        </tr>
        <tr>
            <th>Tanggal Transaksi</th>
            <td>{{ $transaksi->created_at->format('d/m/Y H:i' )}}</td>
        </tr>
        <tr>
            <th>Nomor HP</th>
            <td>{{ $transaksi->no_hp }}</td>
        </tr>
        <tr>
            <th>Alamat Lengkap</th>
            <td>{{ $transaksi->alamat }}</td>
        </tr>
    </table>

    <h4 class="mb-3">Rincian Pembelian</h4>
    <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Produk</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_produk }}</td>
                <td>Rp{{ number_format( $item->harga, 0,',','.' )}}</td>
                <td>{{ $item->jumlah }}</td>
                <td>Rp{{ number_format( $item->subtotal, 0,',','.' )}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h5 class="text-end my-3">
        Total Pembelian: Rp{{ number_format($transaksi->total_harga, 0,',','.' )}}
    </h5>

    <div class=" d-flex gap-2">
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection