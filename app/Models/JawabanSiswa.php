<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table    = 'jawaban_siswa';
    protected $fillable = ['id_siswa', 'id_soal', 'jawaban'];

    public function siswa() { return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa'); }
    public function soal()  { return $this->belongsTo(Soal::class, 'id_soal', 'id_soal'); }
}