<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MinatLahan extends Model
{
    protected $table = 'minat_lahan';

    public $timestamps = false;

    protected $fillable = [
        'lahan_id',
        'pembeli_id',
        'pesan_singkat',
        'status_peminat'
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