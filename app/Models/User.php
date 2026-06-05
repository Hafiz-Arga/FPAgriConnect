<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'role',
        'foto_profil',
        'alamat_pengiriman',
        'status_verifikasi',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Produk milik petani
    public function produk()
    {
        return $this->hasMany(Produk::class, 'petani_id');
    }

    // Lahan milik petani
    public function lahan()
    {
        return $this->hasMany(Lahan::class, 'petani_id');
    }

    // Keranjang milik pembeli
    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'pembeli_id');
    }

    // Pesanan milik pembeli
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'pembeli_id');
    }

    // Pengajuan minat lahan
    public function pengajuanMinat()
    {
        return $this->hasMany(PengajuanMinat::class, 'pembeli_id');
    }

    // Chat yang dikirim
    public function pesanTerkirim()
    {
        return $this->hasMany(ChatMessage::class, 'pengirim_id');
    }

    // Chat yang diterima
    public function pesanDiterima()
    {
        return $this->hasMany(ChatMessage::class, 'penerima_id');
    }
}