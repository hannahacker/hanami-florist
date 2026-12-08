@extends('layout.admin')

@section('title', 'Data Produk')
@section('subtitle', 'Kelola data produk bunga Hanami Florist')

@section('content')
@include('admin._alert')
<section class="panel">
    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Daftar Produk</span>
            </h2>
            <p class="text-muted mb-0">Daftar seluruh produk bunga Hanami Florist.</p>
        </div>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $item)
                <tr>
                    <td class="fw-semibold text-center">{{ $produk->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="table-media"><img class="product-thumb" src="
                                {{ $item->gambar_url }}"
                                alt="{{ $item->nama_produk }}"><span>{{ $item->nama_produk }}</span></div>
                    </td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>
                        @if ($item->stok > 0)
                        <span class=" badge text-bg-success">Tersedia</span>
                        @else
                        <span class="badge text-bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>Rp{{number_format( $item->harga, 0,',','.')}}</td>
                    <td>{{ $item->stok }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('admin.produk.show', $item) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('admin.produk.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Hapus produk ini?')">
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
                    <td colspan="7" class="text-center">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $produk->links() }}
</section>
@endsection