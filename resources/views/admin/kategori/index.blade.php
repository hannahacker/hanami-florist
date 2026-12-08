@extends('layout.admin')

@section('title', 'Data Kategori')
@section('subtitle', 'Daftar kategori produk Hanami Florist')

@section('content')
@include('admin._alert')
<section class="panel">
    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Daftar Kategori</span>
            </h2>
            <p class="text-muted mb-0">Daftar kategori produk Hanami Florist.</p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                <tr>
                    <td class="fw-semibold text-center">{{ $loop->iteration }}</td>
                    <td>
                        <div class="table-media"><span>{{ $item->nama_kategori }}</span></div>
                    </td>
                    <td>{{ $item->produk_count }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Kategori ini punya {{ $item->produk_count }} produk. Semua produknya ikut terhapus. Lanjutkan?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection