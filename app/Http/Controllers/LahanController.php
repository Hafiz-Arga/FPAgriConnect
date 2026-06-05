<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\PengajuanMinat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LahanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Cari Lahan
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        // Query dasar sama seperti cari_lahan.php
        $query = Lahan::with('petani')
            ->where('status', 'approved')
            ->where('status_listing', 'Buka');

        // Fitur pencarian
        if ($request->filled('search')) {

            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {

                $q->where('komoditas', 'like', '%' . $keyword . '%')
                  ->orWhere('alamat_lahan', 'like', '%' . $keyword . '%');

            });
        }

        // Urut terbaru
        $lahan = $query
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('lahan.index', compact('lahan'));
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Lahan
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        // Hanya pembeli
        if (Auth::user()->role !== 'Pembeli') {
            abort(403);
        }

        $lahan = Lahan::with('petani')
            ->findOrFail($id);

        // Cek apakah pembeli sudah pernah mengajukan minat
        $pengajuan = PengajuanMinat::where('lahan_id', $id)
            ->where('pembeli_id', Auth::id())
            ->first();

        return view(
            'lahan.show',
            compact(
                'lahan',
                'pengajuan'
            )
        );
    }
    public function lahanSaya()
{
    $lahan = Lahan::where('petani_id', auth()->id())
        ->latest('id')
        ->get();

    return view('lahan.saya', compact('lahan'));
}
    
}