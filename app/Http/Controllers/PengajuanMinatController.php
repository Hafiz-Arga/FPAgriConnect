<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\PengajuanMinat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanMinatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Ajukan Minat
    |--------------------------------------------------------------------------
    */
    public function index()
{
    $pengajuan = PengajuanMinat::with([
            'lahan',
            'pembeli'
        ])
        ->whereHas('lahan', function ($q) {
            $q->where('petani_id', auth()->id());
        })
        ->latest('id')
        ->get();

    return view(
        'pengajuan-minat.index',
        compact('pengajuan')
    );
}
    public function store(Request $request, $id)
    {
        if (Auth::user()->role !== 'Pembeli') {
            abort(403);
        }

        $request->validate([
            'pesan_singkat' => 'required|string|max:1000'
        ]);

        $lahan = Lahan::findOrFail($id);

        $cek = PengajuanMinat::where('lahan_id', $id)
            ->where('pembeli_id', Auth::id())
            ->exists();

        if ($cek) {
            return back()
                ->with('error', 'Anda sudah pernah mengajukan minat.');
        }

        PengajuanMinat::create([
            'lahan_id' => $lahan->id,
            'pembeli_id' => Auth::id(),
            'pesan' => $request->pesan_singkat,
            'status' => 'Menunggu'
        ]);

        return back()
            ->with('success', 'Minat berhasil diajukan.');
    }
}