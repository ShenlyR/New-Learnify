<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';
    protected $primaryKey = 'id_materi'; 

    protected $fillable = [
        'id_mentor', 'judul_materi', 'mata_pelajaran',
        'deskripsi', 'link_video', 'tingkat_kelas', 'tanggal_upload',
    ];

    public function mentor() { return $this->belongsTo(Mentor::class, 'id_mentor', 'id_mentor'); }
}
