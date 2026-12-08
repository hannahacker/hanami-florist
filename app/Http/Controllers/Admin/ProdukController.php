<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

 
class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produk = Produk::with('kategori')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_produk', 'like', "%{$cari}%"))
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();
    
        return view('admin.data-produk', compact('produk'));
    }


    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $produk = new Produk();
 
        return view('admin.produk.create', compact('kategori', 'produk'));

    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }
 
        Produk::create($data);
 
        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
 * Aturan validasi yang dipakai bersama oleh store() dan update().
 */
private function validasi(Request $request): array
{
    $data = $request->validate([
        'kategori_id'  => 'required|exists:kategori,id',
        'nama_produk'  => 'required|string|max:150',
        'deskripsi'    => 'required|string',
        'harga'        => 'required|integer|min:0',
        'stok'         => 'required|integer|min:0',
        'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'required' => ':attribute wajib diisi.',
        'string'   => ':attribute harus berupa teks.',
        'integer'  => ':attribute harus berupa angka bulat.',
        'max'      => ':attribute melebihi batas yang diizinkan.',
        'min'      => ':attribute kurang dari batas yang diizinkan.',
        'exists'   => 'Kategori yang dipilih tidak valid.',
        'image'    => ':attribute harus berupa gambar.',
        'mimes'    => ':attribute harus berformat JPG atau PNG.',
    ], [
        'kategori_id'  => 'Kategori',
        'nama_produk'  => 'Nama Produk',
        'deskripsi'    => 'Deskripsi',
        'harga'        => 'Harga',
        'stok'         => 'Stok',
        'gambar'       => 'Gambar',
    ]);

    // File gambar diproses terpisah (lihat store dan update)
    unset($data['gambar']);
 
    return $data;

}

 
    public function show(Produk $produk)
    {
        return view('admin.produk.show', compact('produk'));
    }
 
    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
 
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }
 
    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($produk);   // buang file lama
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);
 
        return redirect()->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');

    }
 
    public function destroy(Produk $produk)
    {
        $this->hapusGambar($produk);
        $produk->delete();
 
        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dihapus.');

    }

    private function hapusGambar(Produk $produk): void
    {
        // Hanya hapus file hasil upload, jangan hapus aset template (produk/...)
        if ($produk->gambar && str_starts_with($produk->gambar, 'produk/')) {
            Storage::disk('public')->delete($produk->gambar);
        }
    }


}