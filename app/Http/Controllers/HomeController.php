<?php
 
namespace App\Http\Controllers;
 
use App\Models\Produk;
use App\Models\Kategori;

 
class HomeController extends Controller
{
    public function beranda()
    {
        $produk = Produk::with('kategori')->latest()->get();
        $produkBouquet = $produk->where('kategori.nama_kategori', 'Bouquet');
        $produkArrangement = $produk->where('kategori.nama_kategori', 'Flower Arrangement');
        $produkStanding = $produk->where('kategori.nama_kategori', 'Standing Flower');
        $produkSatuan = $produk->where('kategori.nama_kategori', 'Bunga Satuan');
        return view('user.home', compact('produk', 'produkBouquet','produkArrangement','produkStanding','produkSatuan'));
    }
 
    public function katalogProduk()
    {
        // Produk terbaru tampil paling atas
        $produk = Produk::with('kategori')->latest()->paginate(9);
        $kategori = Kategori::with('produk')->get();
        $produkUnggulan = Produk::latest()->take(3)->get();
 
        return view('user.produk.katalog', compact('produk','kategori','produkUnggulan'));
    }
}