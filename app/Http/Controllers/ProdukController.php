<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST PRODUK PETANI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $produk = Produk::where(
            'petani_id',
            Auth::id()
        )->latest('id')->get();

        return view(
            'produk.index',
            compact('produk')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('produk.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PRODUK
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|max:100',
            'kategori'    => 'nullable|max:50',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'deskripsi'   => 'nullable',
        ]);

        Produk::create([
            'petani_id'   => Auth::id(),
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'satuan'      => 'Kg',
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()
            ->route('produk.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $produk = Produk::where(
            'petani_id',
            Auth::id()
        )->findOrFail($id);

        return view(
            'produk.edit',
            compact('produk')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PRODUK
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $request->validate([
            'nama_produk' => 'required|max:100',
            'kategori'    => 'nullable|max:50',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'deskripsi'   => 'nullable',
        ]);

        $produk = Produk::where(
            'petani_id',
            Auth::id()
        )->findOrFail($id);

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()
            ->route('produk.index')
            ->with(
                'success',
                'Produk berhasil diupdate'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PRODUK
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $produk = Produk::where(
            'petani_id',
            Auth::id()
        )->findOrFail($id);

        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with(
                'success',
                'Produk berhasil dihapus'
            );
    }
}