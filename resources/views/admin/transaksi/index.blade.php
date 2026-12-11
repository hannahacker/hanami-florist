@extends('layout.admin')

@section('title', 'Data Transaksi Penjualan')
@section('subtitle', 'Kelola data transaksi Hanami Florist')

@section('content')
@include('admin._alert')
<section class="panel">
    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Daftar
                    Transaksi</span>
            </h2>
            <p class="text-muted mb-0">Daftar seluruh transaksi pembelian Hanami Florist.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>ID Transaksi</th>
                    <th>Nama Pembeli</th>
                    <th>Tanggal Transaksi</th>
                    <th>Total Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $item)
                <tr>
                    <td class="fw-semibold text-center">{{ $transaksi->firstItem() + $loop->index }}</td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nama_pembeli }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i' )}}</td>
                    <td>Rp{{ number_format( $item->total_harga, 0,',','.' )}}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('admin.transaksi.show', $item->id) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $transaksi->links() }}
</section>
@endsection