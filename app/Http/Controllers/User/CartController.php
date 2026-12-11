<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
    public function index(Request $request)
        {
            $cart = $request->session()->get('cart', []);
            $produk = Produk::whereIn('id', array_keys($cart))->get();
            $total = 0;
            foreach ($produk as $item) {
                $total += $item->harga * $cart[$item->id];
            }
            return view('user.cart.index', compact('produk', 'cart', 'total'));  
        }

    public function add(Request $request,$id )
    {
        $produk = Produk::findOrFail($id);
        $cart = $request->session()->get('cart', []);
        if ($produk->stok <= 0){
             return redirect()->back()->with('error', 'Stok produk habis.');
        }
        
        if (isset($cart[$id])){
            if ($cart[$id] >=  $produk->stok) return redirect()->back()->with('error', 'Jumlah pesanan melebihi stok tersedia.');
            $cart[$id]++;
        }else{
            $cart[$id] = 1;
        }

        $request->session()->put('cart',$cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
        
    }   
    
    public function update(Request $request,$id)
    {
        $produk = Produk::findOrFail($id);
        $cart = $request->session()->get('cart', []);
        if (!isset($cart[$id])){
            return redirect()->back()->with('error', 'Produk tidak ditemukan dalam keranjang.');
        }
        $request->validate(['quantity'=>'required|integer|min:1']);
        if ($request->quantity >  $produk->stok){
            return redirect()->back()->with('error', 'Jumlah pesanan melebihi stok tersedia.');
        }
        
        $cart[$id]=(int)$request->quantity;

        $request->session()->put('cart',$cart);
        return redirect()->back()->with('success', 'Jumlah produk berhasil diperbarui.');
        
    } 

    public function destroy(Request $request,$id){
        $cart = $request->session()->get('cart', []);
        unset($cart[$id]);
        $request->session()->put('cart',$cart);
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
        
    }
}