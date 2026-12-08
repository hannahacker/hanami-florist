@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap satu produk')

@section('content')
<div class="text-start">
    <h4 class="mb-3">{{ $produk->nama_produk }}</h4>

    <img src="{{ $produk->gambar_url }}" alt="Cover {{ $produk->nama_produk }}" class="img-thumbnail mb-3"
        style="max-height: 220px;">

    <table class="table table-borderless" style="max-width: 560px;">
        <tr>
            <th style="width: 160px;">Deskripsi</th>
            <td>{{ $produk->deskripsi }}</td>
        </tr>
        <tr>
            <th>Harga</th>
            <td>Rp{{number_format( $produk->harga, 0,',','.')}}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $produk->kategori->nama_kategori }}</td>
        </tr>
        <tr>
            <th>Stok</th>
            <td>{{ $produk->stok }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if ($produk->stok > 0)
                <span class="badge bg-success">Tersedia</span>
                @else
                <span class="badge bg-danger">Habis</span>
                @endif
            </td>
        </tr>
    </table>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection