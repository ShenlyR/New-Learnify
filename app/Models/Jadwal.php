<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal'; 

    protected $fillable = [
        'hari', 'jam_mulai', 'jam_selesai',
    ];

    public function kelas() { return $this->hasMany(Kelas::class, 'id_jadwal', 'id_jadwal'); }
}
