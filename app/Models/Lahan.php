<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    protected $table = 'lahan';

    public $timestamps = false;

    protected $fillable = [
        'petani_id',
        'komoditas',
        'luas_lahan',
        'estimasi_panen',
        'deskripsi',
        'alamat_lahan',
        'latitude',
        'longitude',
        'link_gmaps',
        'harga_min',
        'harga_max',
        'bisa_nego',
        'foto_lahan',
        'status_listing',
        'status'
    ];

    public function petani()
    {
        return $this->belongsTo(User::class, 'petani_id');
    }

    public function minatLahan()
    {
        return $this->hasMany(MinatLahan::class, 'lahan_id');
    }

    public function pengajuanMinat()
    {
        return $this->hasMany(PengajuanMinat::class, 'lahan_id');
    }
}