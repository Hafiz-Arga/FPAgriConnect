<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    public $timestamps = false;

    protected $fillable = [
        'pembeli_id',
        'total_harga'
    ];

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }
}