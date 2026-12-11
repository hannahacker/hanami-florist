<div class="rounded position-relative fruite-item">
    <div class="fruite-img">
        <img src="{{ $item->gambar_url }}" class="img-fluid w-100 rounded-top" alt="{{ $item->nama_produk }}">
    </div>
    <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">
        {{ $item->kategori->nama_kategori }}
    </div>
    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
        <h4><a href="#">{{ $item->nama_produk }}</a></h4>
        <p>{{ $item->deskripsi }}</p>
        @if ($item->stok > 0)
        <div class="price">Status - Tersedia ({{ $item->stok }})</div>
        @else
        <div class="price text-danger">Status - Habis</div>
        @endif
        <div class="d-flex justify-content-between flex-lg-wrap">
            <p class="text-dark fs-5 fw-bold mb-0">
                Rp{{number_format( $item->harga, 0,',','.')}}</p>
            <form action="{{ route('user.cart.add', $item->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary">
                    <i class="fa fa-shopping-bag me-2 text-primary"></i>+
                    Keranjang
                </button>
            </form>
        </div>
    </div>
</div>