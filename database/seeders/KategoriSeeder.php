<?php
 
namespace Database\Seeders;
 
use App\Models\Kategori;
use Illuminate\Database\Seeder;
 
class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = ['Bouquet', 'Flower Arrangement', 'Standing Flower', 'Bunga Satuan'];
 
        foreach ($daftarKategori as $nama) {
            Kategori::create(['nama_kategori' => $nama]);
        }
    }
}