<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tryout extends Model
{
    protected $table = 'tryout';
    protected $primaryKey = 'id_tryout'; 

    protected $fillable = [
        'nama_tryout', 'tanggal_tryout',
    ];

    public function kelas() { return $this->belongsToMany(Kelas::class, 'mempunyai', 'id_tryout', 'id_kelas'); }
    public function siswa() { return $this->belongsToMany(Siswa::class, 'mengerjakan', 'id_tryout', 'id_siswa')->withPivot('nilai', 'ranking_tryout')->withTimestamps(); }
    public function soal() { return $this->hasMany(Soal::class, 'id_tryout', 'id_tryout'); }
}
