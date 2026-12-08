<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Produk extends Model
{
    use HasFactory;   // agar model dapat memakai ProdukFactory
 
    protected $table = 'produk';
 
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
    ];
 
    // Setiap produk dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Alamat gambar sampul: dipanggil sebagai $produk->gambar_url
    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('assetsUser/img/rose-bouquet.jpeg');   // gambar bawaan
        }
 
        return str_starts_with($this->gambar, 'produk/')
            ? asset('storage/' . $this->gambar)       // aset template
            : asset('assetsUser/img/' . $this->gambar);             // hasil upload
    }

}