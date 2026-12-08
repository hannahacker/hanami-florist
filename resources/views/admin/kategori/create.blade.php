@extends('layout.admin')

@section('title', 'Tambah Kategori')
@section('subtitle', 'Tambahkan kategori produk baru')

@section('content')
<div class="text-start">
    <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('admin.kategori._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Simpan
            </button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection