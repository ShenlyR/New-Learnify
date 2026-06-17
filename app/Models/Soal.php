<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table      = 'soal';
    protected $primaryKey = 'id_soal';

    protected $fillable = [
        'id_tryout', 'pertanyaan',
        'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban_benar',
    ];

    public function tryout()
    {
        return $this->belongsTo(Tryout::class, 'id_tryout', 'id_tryout');
    }
}