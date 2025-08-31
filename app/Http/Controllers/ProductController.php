<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

use function Laravel\Prompts\confirm;

class ProductController extends Controller
{
    public function index()
    {
        $product  = Product::all();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data produk ini?');
        return view('product.index', compact('product'));
    }

    public function store(Request $request)
    {
        // dd(Product::nomorsku());
        $id = $request->id;
        $request->validate([
            'nama_produk' => 'required|unique:products,nama_produk,' . $id,
            'harga_jual' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'stok_minimal' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
        ],[
            'nama_produk.required' => 'Nama produk harus diisi',
            'nama_produk.unique' => 'Nama produk sudah ada',
            'harga_jual.required' => 'Harga jual harus diisi',
            'harga_jual.numeric' => 'Harga jual harus berupa angka',
            'harga_beli.required' => 'Harga beli harus diisi',
            'harga_beli.numeric' => 'Harga beli harus berupa angka',
            'stok.required' => 'Stok harus diisi',
            'stok.numeric' => 'Stok harus berupa angka',
            'stok_minimal.required' => 'Stok minimal harus diisi',
            'stok_minimal.numeric' => 'Stok minimal harus berupa angka',
            'is_active.required' => 'Status aktif harus dipilih',
            'kategori_id.required' => 'Kategori harus dipilih',
            'kategori_id.exists' => 'Kategori tidak ditemukan',
        ]);

        $newRequest = [
            'id' => $id,
            'nama_produk' => $request->nama_produk,
            'harga_jual' => $request->harga_jual,
            'harga_beli' => $request->harga_beli,
            'stok' => $request->stok,
            'stok_minimal' => $request->stok_minimal,
            'is_active' => $request->is_active ? true : false,
            'kategori_id' => $request->kategori_id,
        ];

        if(!$id){
            $newRequest['sku'] = Product::nomorsku();
        }

        Product::updateOrCreate(
            ["id" => $id],
            $newRequest
        );
        toast()->success('Data berhasil disimpan');
        return redirect()->route('master-data.product.index');
        
        // dd($request->all());
    }

    public function destroy(String $id)
    {
        $product = Product::find($id);
        $product->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.product.index');
    }

    public function getData(Request $request)
    {
        $search = $request->query('search');
        $query = Product::query();
        $products = $query->where('nama_produk', 'like', "%$search%")->get();
        return response()->json($products);
    }

    public function cekStok()
    {
        $id = request()->query('id');
        $stok = Product::find($id)->stok;
        return response()->json($stok);
    }

    public function cekHarga()
    {
        $id = request()->query('id');
        $harga = Product::find($id)->harga_jual;
        return response()->json($harga);
    }
}
