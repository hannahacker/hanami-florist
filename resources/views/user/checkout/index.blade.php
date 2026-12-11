@extends('layout.user')

@section('title', 'Katalog Produk - Hanami Florist')

@section('content')
<!-- Checkout Page Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <h1 class="mb-4">Billing details</h1>
        @if ($errors->any())
        <div class=" alert alert-danger">{{$errors->first()}}</div>
        @endif
        <form action="{{ route('user.checkout.store') }}" method="POST">
            @csrf
            <div class="row g-5">
                <div class="col-md-12 col-lg-6 col-xl-7">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-item w-100">
                                <label class="form-label my-3">Nama Pembeli<sup>*</sup></label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-item">
                        <label class="form-label my-3">Alamat Lengkap<sup>*</sup></label>
                        <input type="text" class="form-control" placeholder="Masukkan alamat lengkap" name="alamat"
                            required>
                    </div>
                    <div class="form-item">
                        <label class="form-label my-3">Nomor HP<sup>*</sup></label>
                        <input type="tel" class="form-control" name="no_hp" maxlength="20" required>
                    </div>
                </div>
                <div class="col-md-12 col-lg-6 col-xl-5">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Products</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produk as $item)
                                <tr>
                                    <th scope="row">
                                        <div class="d-flex align-items-center mt-2">
                                            <img src="{{$item->gambar_url}}" class="img-fluid rounded-circle"
                                                style="width: 90px; height: 90px;" alt="{{$item->nama_produk}}">
                                        </div>
                                    </th>
                                    <td class="py-5">{{$item->nama_produk}}</td>
                                    <td class="py-5">Rp{{number_format( $item->harga, 0,',','.')}}</td>
                                    <td class="py-5">{{$cart[$item->id]}}</td>
                                    <td class="py-5">
                                        Rp{{number_format( $item->harga * $cart[$item->id], 0,',','.')}}
                                    </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <th scope="row">
                                    </th>
                                    <td class="py-5"></td>
                                    <td class="py-5"></td>
                                    <td class="py-5">
                                        <p class="mb-0 text-dark py-3">Subtotal</p>
                                    </td>
                                    <td class="py-5">
                                        <div class="py-3 border-bottom border-top">
                                            <p class="mb-0 text-dark">Rp{{number_format( $total, 0,',','.')}}</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                    </th>
                                    <td class="py-5">
                                        <p class="mb-0 text-dark text-uppercase py-3">TOTAL</p>
                                    </td>
                                    <td class="py-5"></td>
                                    <td class="py-5"></td>
                                    <td class="py-5">
                                        <div class="py-3 border-bottom border-top">
                                            <p class="mb-0 text-dark">Rp{{number_format( $total, 0,',','.')}}</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                        <button type="submit"
                            class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">Place
                            Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Checkout Page End -->
@endsection