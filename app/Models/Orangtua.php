<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orangtua extends Model
{
    protected $table = 'orangtua';
    protected $primaryKey = 'id_orangtua';

    protected $fillable = [
        'user_id', 'nama_orangtua', 'alamat',
        'no_hp', 'email' 
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function siswa() { return $this->hasMany(Siswa::class, 'id_orangtua', 'id_orangtua'); }
    public function pembayaran() { return $this->hasMany(Pembayaran::class, 'id_orangtua', 'id_orangtua'); }
}
