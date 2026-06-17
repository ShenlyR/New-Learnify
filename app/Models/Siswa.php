<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catatan; // Mengarah ke model Note pembawa tabel notes

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    
    protected $fillable = [
        'user_id', 
        'id_orangtua', 
        'id_kelas', 
        'nama_siswa', 
        'jenis_kelamin', 
        'tanggal_lahir', 
        'alamat', 
        'no_hp', 
        'email', 
        'asal_sekolah', 
        'tingkat_kelas', 
        'foto'
    ];

    // ===== RELASI USER & ORANG TUA =====
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function orangtua()
    {
        return $this->belongsTo(Orangtua::class, 'id_orangtua', 'id_orangtua');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    // ===== RELASI TRYOUT =====
    public function tryouts()
    {
        return $this->belongsToMany(Tryout::class, 'mengerjakan', 'id_siswa', 'id_tryout')
                    ->withPivot('nilai', 'ranking_tryout')
                    ->withTimestamps();
    }

    // ===== RELASI CATATAN (Dua Bahasa Sekaligus Agar Aman) =====
    
    // 1. Melayani panggilan dari SiswaKursusController baris ke-30 ($siswa->catatan())
    public function catatan()
    {
        return $this->hasMany(Catatan::class, 'id_siswa', 'id_siswa');
    }

    // 2. Melayani panggilan dari SiswaNotesController & Foreach di Blade ($siswa->notes)
    public function notes()
    {
        return $this->hasMany(Catatan::class, 'id_siswa', 'id_siswa');
    }
}