<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $table = 'mentor';
    protected $primaryKey = 'id_mentor'; 

    protected $fillable = [
        'user_id', 'nama_mentor', 'jenis_kelamin',
        'tanggal_lahir', 'alamat', 'mata_pelajaran',
        'no_hp', 'email', 'foto',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function kelas() { return $this->hasMany(Kelas::class, 'id_mentor', 'id_mentor'); }
    public function materi() { return $this->hasMany(Materi::class, 'id_mentor', 'id_mentor'); }
}
