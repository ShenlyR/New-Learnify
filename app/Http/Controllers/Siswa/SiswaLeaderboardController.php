<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Tryout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaLeaderboardController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        $leaderboard = Siswa::with(['tryouts' => function($q){
            $q->withPivot('nilai', 'ranking_tryout');
        }])->get()

        ->map(function($s){
            $s->total_nilai = $s->tryouts->sum(fn($t) => $t->pivot->nilai ?? 0);
            $s->total_tryout = $s->tryouts->count();
            return $s;
        })
        
        ->sortByDesc('total_nilai')
        ->values();

        $nilai_saya = $siswa->tryouts()->withPivot('nilai', 'ranking_tryout')->get();

        return view('siswa.leaderboard', compact('leaderboard', 'nilai_saya', 'siswa'));
    }
}
