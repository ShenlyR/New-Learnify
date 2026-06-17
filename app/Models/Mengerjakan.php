<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mengerjakan extends Model
{
    protected $table = 'mengerjakan';
    public $incrementing = false; 

    protected $fillable = [
        'id_siswa', 'id_tryout', 'nilai',
        'nilai_tryout', 
    ];
}
