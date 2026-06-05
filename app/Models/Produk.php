<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'petani_id',
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'satuan',
        'foto_produk',
        'deskripsi',
    ];

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function petani()
    {
        return $this->belongsTo(User::class, 'petani_id');
    }
}