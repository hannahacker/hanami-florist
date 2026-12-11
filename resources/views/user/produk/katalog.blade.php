@extends('layout.user')

@section('title', 'Katalog Produk - Hanami Florist')

@section('content')
<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Katalog Produk</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active text-white">Katalog Produk</li>
    </ol>
</div>
<!-- Single Page Header End -->


<!-- Fruits Shop Start-->
<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <h1 class="mb-4">Koleksi Bunga Hanami Florist</h1>
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="row g-4">
                    <div class="col-lg-3">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <h4>Kategori Produk</h4>
                                    <ul class="list-unstyled fruite-categorie">
                                        @forelse ($kategori as $item)
                                        <li>
                                            <div class="d-flex justify-content-between fruite-name">
                                                <span class="text-primary"><i
                                                        class="fas fa-apple-alt me-2"></i>{{ $item->nama_kategori }}</span>
                                                <span>({{count( $item->produk )}})</span>
                                            </div>
                                        </li>
                                        @empty
                                        <li>
                                            <div class="col-12 text-center">
                                                <p>Belum ada kategori.</p>
                                            </div>
                                        </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <h4 class="mb-3">Produk Unggulan</h4>
                                @forelse ($produkUnggulan as $item)
                                <div class="d-flex align-items-center justify-content-start">
                                    <div class="rounded me-4" style="width: 100px; height: 100px;">
                                        <img src="{{ $item->gambar_url }}" class="img-fluid rounded"
                                            alt="{{ $item->nama_produk }}">
                                    </div>
                                    <div>
                                        <h6 class="mb-2">{{ $item->nama_produk }}</h6>
                                        <div class="d-flex mb-2">
                                            <h5 class="fw-bold me-2">Rp{{number_format( $item->harga, 0,',','.')}}</h5>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center">
                                    <p>Belum ada produk unggulan.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="row g-4 justify-content-center">
                            @forelse ($produk as $item)
                            <div class="col-md-6 col-lg-6 col-xl-4">
                                @include('user.produk.kartu-produk')
                            </div>
                            @empty
                            <div class="col-12 text-center">
                                <p>Belum ada produk pada katalog.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="pagination d-flex justify-content-center mt-5">
                        {{ $produk->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<!-- Fruits Shop End-->
@endsection