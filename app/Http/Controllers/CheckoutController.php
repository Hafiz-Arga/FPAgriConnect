<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
            ->where('pembeli_id', Auth::id())
            ->get();

        return view('checkout.index', compact('items'));
    }

    public function proses()
    {
        DB::beginTransaction();

        try {

            $keranjang = Keranjang::with('produk')
                ->where('pembeli_id', Auth::id())
                ->get();

            $total = 0;

            foreach($keranjang as $item)
            {
                $total +=
                    $item->produk->harga *
                    $item->jumlah;
            }

            $pesanan = Pesanan::create([
                'pembeli_id' => Auth::id(),
                'total_harga' => $total,
                'status' => 'Menunggu'
            ]);

            foreach($keranjang as $item)
            {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $item->produk_id,
                    'jumlah' => $item->jumlah,
                    'harga' => $item->produk->harga
                ]);

                $item->produk->stok -= $item->jumlah;
                $item->produk->save();
            }

            Keranjang::where(
                'pembeli_id',
                Auth::id()
            )->delete();

            DB::commit();

            return redirect()
                ->route('keranjang.index')
                ->with(
                    'success',
                    'Checkout berhasil'
                );

        } catch (\Exception $e) {

            DB::rollback();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}