<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
            ->where('pembeli_id', Auth::id())
            ->get();

        return view('keranjang.index', compact('items'));
    }

    public function tambah($id)
    {
        $produk = Produk::findOrFail($id);

        $cek = Keranjang::where('pembeli_id', Auth::id())
            ->where('produk_id', $produk->id)
            ->first();

        if($cek)
        {
            $cek->jumlah += 1;
            $cek->save();
        }
        else
        {
            Keranjang::create([
                'pembeli_id' => Auth::id(),
                'produk_id' => $produk->id,
                'jumlah' => 1
            ]);
        }

        return back()->with(
            'success',
            'Produk berhasil ditambahkan ke keranjang'
        );
    }

    public function hapus($id)
    {
        Keranjang::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Item berhasil dihapus'
        );
    }
}