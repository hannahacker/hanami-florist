<?php
 
namespace Database\Factories;
 
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;
 
class ProdukFactory extends Factory
{
    /**
     * "Cetakan" satu data produk palsu.
     */
    public function definition(): array
    {
        return [
            'kategori_id'  => Kategori::inRandomOrder()->value('id'),
            'nama_produk'  => fake()->randomElement(['Lily Bouquet', 'Sunflower Bouquet', 'Daisy Bouquet', 
                            'Jasmine Arrangement', 'Carnation Bouquet']),
            'deskripsi'    => fake()->paragraph(),
            'harga'        => fake()->numberBetween(100000, 500000),
            'stok'         => fake()->numberBetween(0, 15),
            'gambar'       => fake()->randomElement(['rose-bouquet.jpeg', 'tulip-bouquet.jpeg', 'orchid-arrangement.jpeg']),
        ];
    }
}