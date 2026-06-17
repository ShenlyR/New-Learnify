<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran'; 

    protected $fillable = [
        'id_orangtua', 'tanggal_bayar', 'jumlah_bayar',
        'metode_pembayaran', 'status_pembayaran',
    ];

    public function orangtua() { return $this->belongsTo(Orangtua::class, 'id_orangtua', 'id_orangtua'); }
}
