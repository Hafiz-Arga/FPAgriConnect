<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | PETANI
        |--------------------------------------------------------------------------
        */

        if($user->role == 'Petani')
        {
            $jumlahProduk = Produk::where(
                'petani_id',
                $user->id
            )->count();

            $jumlahLahan = 1;

            $jumlahPesanan = 0;

            return view(
                'dashboard_petani',
                compact(
                    'user',
                    'jumlahProduk',
                    'jumlahLahan',
                    'jumlahPesanan'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PEMBELI
        |--------------------------------------------------------------------------
        */

        if($user->role == 'Pembeli')
        {
            $jumlahProduk = Keranjang::where(
                'pembeli_id',
                $user->id
            )->count();

            $jumlahPesanan = Pesanan::where(
                'pembeli_id',
                $user->id
            )->count();

            $jumlahLahan = 0;

            return view(
                'dashboard_pembeli',
                compact(
                    'user',
                    'jumlahProduk',
                    'jumlahLahan',
                    'jumlahPesanan'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        return view(
            'dashboard_admin',
            compact('user')
        );
    }
}