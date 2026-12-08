@extends ('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman admin Hanami Florist')

@section('content')
<div class="row g-3 mt-1">
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-primary">
            <div class="metric-top">
                <span class="metric-label">Total Produk</span>
                <span class="metric-icon"><i class="bi bi-currency-dollar" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value">{{ $totalProduk }}</div>
            <div class="metric-meta">
                <span>Jumlah seluruh produk</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-success">
            <div class="metric-top">
                <span class="metric-label">Produk Tersedia</span>
                <span class="metric-icon"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value">{{ $produkTersedia }}</div>
            <div class="metric-meta">
                <span>Produk siap dijual</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-warning">
            <div class="metric-top">
                <span class="metric-label">Produk Habis</span>
                <span class="metric-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value">{{ $produkHabis }}</div>
            <div class="metric-meta">
                <span>Produk dengan stok habis</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-danger">
            <div class="metric-top">
                <span class="metric-label">Total Kategori</span>
                <span class="metric-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value">{{ $totalKategori }}</div>
            <div class="metric-meta">
                <span>Jumlah seluruh kategori</span>
            </div>
        </article>
    </div>
</div>
@endsection