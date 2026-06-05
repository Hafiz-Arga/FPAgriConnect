<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanMinat extends Model
{
    protected $table = 'pengajuan_minat';

    public $timestamps = false;

    protected $fillable = [
        'lahan_id',
        'pembeli_id',
        'pesan',
        'status'
    ];

    public function lahan()
    {
        return $this->belongsTo(Lahan::class, 'lahan_id');
    }

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }
}