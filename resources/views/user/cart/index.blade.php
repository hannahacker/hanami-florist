@extends('layout.user')

@section('title', 'Katalog Produk - Hanami Florist')

@section('content')
<!-- Cart Page Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Products</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total</th>
                        <th scope="col">Handle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                    <tr>
                        <th scope="row">
                            <div class="d-flex align-items-center">
                                <img src="{{$item->gambar_url}}" class="img-fluid me-5 rounded-circle"
                                    style="width: 80px; height: 80px;" alt="{{$item->nama_produk}}">
                            </div>
                        </th>
                        <td>
                            <p class="mb-0 mt-4">{{$item->nama_produk}}</p>
                        </td>
                        <td>
                            <p class="mb-0 mt-4">Rp{{number_format( $item->harga, 0,',','.')}}</p>
                        </td>
                        <td>
                            <form action="{{ route('user.cart.update', $item->id) }}" method="POST"
                                class="cart-update-form">
                                @csrf
                                @method('PATCH')
                                <div class="input-group quantity mt-4" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button type="button"
                                            class="btn btn-sm btn-minus rounded-circle bg-light border">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control form-control-sm text-center border-0"
                                        value="{{$cart[$item->id]}}" name="quantity" readonly>
                                    <div class=" input-group-btn">
                                        <button type="button"
                                            class="btn btn-sm btn-plus rounded-circle bg-light border">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </td>
                        <td>
                            <p class="mb-0 mt-4">
                                Rp{{number_format( $item->harga * $cart[$item->id], 0,',','.')}}
                            </p>
                        </td>
                        <td>
                            <form action="{{ route('user.cart.destroy', $item->id) }}" method="POST"
                                class="cart-update-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-md rounded-circle bg-light border mt-4">
                                    <i class="fa fa-times text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class=" text-center py-5" colspan=" 6">
                            <p>Keranjang belanja masih kosong.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="row g-4 justify-content-end">
            <div class="col-8"></div>
            <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                <div class="bg-light rounded">
                    <div class="p-4">
                        <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0 me-4">Subtotal:</h5>
                            <p class="mb-0">Rp{{number_format( $total, 0,',','.')}}</p>
                        </div>
                    </div>
                    <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                        <h5 class="mb-0 ps-4 me-4">Total</h5>
                        <p class="mb-0 pe-4">Rp{{number_format( $total, 0,',','.')}}</p>
                    </div>
                    <a href="{{ route('user.checkout.index') }}"
                        class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4">Proceed
                        Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Cart Page End -->
@endsection