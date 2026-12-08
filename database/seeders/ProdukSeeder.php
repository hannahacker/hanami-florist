<?php
 
namespace Database\Seeders;
 
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
 
class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: produk yang sudah kita tampilkan pada pertemuan 10
        $bouquet = Kategori::where('nama_kategori', 'Bouquet')->first();
        $arrangement  = Kategori::where('nama_kategori', 'Flower Arrangement')->first();
 
        Produk::create([
            'kategori_id'  => $bouquet->id,
            'nama_produk'  => 'Rose Bouquet',
            'harga'        =>  150000,
            'stok'         =>  10,
            'gambar'       => 'rose-bouquet.jpeg',
            'deskripsi'    => 'Rangkaian mawar segar untuk mengungkapkan kasih sayang.',
        ]);
 
         Produk::create([
            'kategori_id'  => $bouquet->id,
            'nama_produk'  => 'Tulip Bouquet',
            'harga'        =>  350000,
            'stok'         =>  5,
            'gambar'        => 'tulip-bouquet.jpeg',
            'deskripsi'    => 'Buket tulip elegan untuk berbagai momen spesial.',
        ]);
 
         Produk::create([
            'kategori_id'  => $arrangement->id,
            'nama_produk'  => 'Orchid Arrangement',
            'harga'        =>  350000,
            'stok'         =>  0,
            'gambar'        => 'orchid-arrangement.jpeg',
            'deskripsi'    => 'Rangkaian bunga anggrek dengan sentuhan elegen.',
        ]);
 
        // 2) Data dummy: 12 produk acak dibuat oleh ProdukFactory
        // Produk::factory()->count(12)->create();
    }
}