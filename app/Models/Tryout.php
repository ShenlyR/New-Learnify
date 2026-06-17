<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tryout extends Model
{
    protected $primaryKey = 'id_tryout';
    protected $table = 'tryout'; // ← tambah ini
    protected $fillable = ['nama_tryout', 'tanggal_tryout'];

    public function soal()
    {
        return $this->hasMany(Soal::class, 'id_tryout', 'id_tryout');
    }

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'mempunyai', 'id_tryout', 'id_kelas');
    }

    public function mengerjakan()
    {
        return $this->hasMany(Mengerjakan::class, 'id_tryout', 'id_tryout');
    }
}
