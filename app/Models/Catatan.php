<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';
    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_siswa', 'id_materi', 'judu_catatan', 'isi_catatan',
    ];

    public function siswa() { return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa'); }
    public function materi() { return $this->belongsTo(Materi::class, 'id_materi', 'id_materi'); }
}
