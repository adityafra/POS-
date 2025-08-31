<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use Illuminate\Http\Request;
use Illuminate\support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = kategori::all();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $id = $request->input('id');
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $id,
            'deskripsi' => 'required|max:100|min:10',
        ],[
            'nama_kategori.required' => 'Nama Kategori harus diisi',
            'nama_kategori.unique' => 'Nama Kategori sudah ada',
            'deskripsi.required' => 'Deskripsi harus diisi',
            'deskripsi.max' => 'Deskripsi maksimal 100 karakter',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter',
        ]);
        
        Kategori::updateOrCreate(
            ['id' => $id],
            [
                'nama_kategori' => $request->input('nama_kategori'),
                'slug' => Str::slug($request->input('nama_kategori')),
                'deskripsi' => $request->input('deskripsi')
            ]
        );
        toast()->success('Data berhasil disimpan');
        return redirect()->route('master-data.kategori.index');
    }

    public function destroy(String $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.kategori.index');
    }
}
