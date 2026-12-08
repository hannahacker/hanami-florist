<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')           // kolom relasi ke tabel kategori
                  ->constrained('kategori')
                  ->cascadeOnDelete();
            $table->string('nama_produk', 150);
            $table->text('deskripsi');
            $table->decimal('harga', 10,2);
            $table->unsignedInteger('stok')->default(0);
            $table->string('gambar')->nullable();       // nama file gambar produk
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};