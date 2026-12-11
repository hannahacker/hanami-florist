<?php

namespace App\Http\Controllers\User;

use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
        {
            $cart = $request->session()->get('cart', []);
            if (empty($cart)) return redirect()->route('user.cart.index')->with('error', 'Keranjang belanja masih kosong.');
            $produk = Produk::whereIn('id', array_keys($cart))->get();
            if ($produk->count() != count($cart)){
            return redirect()->route('user.cart.index')->with('error', 'Terdapat produk yang sudah tidak tersedia.');
        }
            $total = 0;
            foreach ($produk as $item) {
                $total += $item->harga * $cart[$item->id];
            }
            return view('user.checkout.index', compact('produk', 'cart', 'total'));  
        }
        
    public function store(Request $request)
    {
        $request->validate(['alamat'=>'required|string|max:500']);
        $request->validate(['no_hp'=>'required|string|max:20']);
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) return redirect()->route('user.cart.index')->with('error', 'Keranjang belanja masih kosong.');
       
        DB::transaction(function () use ($request,$cart) {
            $produk = Produk::whereIn('id', array_keys($cart))->lockForUpdate()->get();
            if ($produk->count() != count($cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Terdapat produk yang sudah tidak tersedia.']);
                }
            $total = 0;
            foreach ($produk as $item) {
                if ($cart[$item->id] < 1 || $cart[$item->id] > $item->stok) {
                throw ValidationException::withMessages([
                    'cart' => 'Jumlah pesanan tidak sesuai dengan stok tersedia.']);
                        }
                    $total += $item->harga * $cart[$item->id];
            }
            
            $transaksi = Transaksi::create([
                'user_id'       => $request->user()->id,
                'nama_pembeli'  => $request->user()->name,
                'no_hp'         => $request->no_hp,
                'alamat'        => $request->alamat,
                'total_harga'   => $total,
            ]);

            foreach ($produk as $item) {
                DetailTransaksi::create([
                'transaksi_id'  => $transaksi->id,
                'produk_id'     => $item->id,
                'nama_produk'   => $item->nama_produk,
                'harga'         => $item->harga,
                'jumlah'        => $cart[$item->id],
                'subtotal'      => $item->harga * $cart[$item->id],
            ]);

            $item->decrement('stok', $cart[$item->id]);
            }
        });

        $request->session()->forget('cart');
        return redirect()->route('user.beranda')->with('success', 'Pesanan berhasil dibuat. Terima kasih telah berbelanja di Hanami Florist.');
    }
}