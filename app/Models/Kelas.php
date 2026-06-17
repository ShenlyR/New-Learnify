<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'id_jadwal', 
        'id_mentor', 
        'nama_kelas', 
        'kapasitas', 
    ];

    // ✅ BENAR: Kelas menginduk ke model Jadwal
    public function jadwal() 
    { 
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal'); 
    }

    // ✅ BENAR: Kelas menginduk ke model Mentor
    public function mentor() 
    { 
        return $this->belongsTo(Mentor::class, 'id_mentor', 'id_mentor'); 
    }

    // ✅ BENAR: Satu kelas menampung banyak Siswa (hasMany)
    public function siswa() 
    { 
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas'); 
    }

    // ✅ BENAR: Relasi Many-to-Many ke Tryout melalui tabel pivot 'mempunyai'
    public function tryouts() 
    { 
        return $this->belongsToMany(Tryout::class, 'mempunyai', 'id_kelas', 'id_tryout'); 
    }
}