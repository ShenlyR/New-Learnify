<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaKalenderController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        $jadwals = collect();

        if($siswa->kelas){
            $jadwals = $siswa->kelas->jadwal()->get();
        }

        $tryouts = $siswa->tryouts()->get();

        return view('siswa.kalender', compact('jadwals', 'tryouts', 'siswa')); 
    }
    
}
