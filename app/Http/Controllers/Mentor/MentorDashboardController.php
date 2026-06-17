<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Tryout;
use App\Models\Pembayaran;
use App\Models\Mentor;

class MentorDashboardController extends Controller
{
    public function index()
    {
        $mentor = Mentor::where('user_id', auth()->id())->first();

        $totalKelas = $mentor ? Kelas::where('id_mentor', $mentor->id_mentor)->count() : 0;
        $totalMateri = $mentor ? Materi::where('id_mentor', $mentor->id_mentor)->count() : 0;
        $totalTryout = $mentor ? \Illuminate\Support\Facades\DB::table('mempunyai')
            ->whereIn('id_kelas', Kelas::where('id_mentor', $mentor->id_mentor)->pluck('id_kelas'))
            ->count() : 0;
        $pembayaranPending = Pembayaran::where('status_pembayaran', 'pending')->count();

        return view('mentor.dashboard', compact(
            'totalKelas', 'totalMateri', 'totalTryout', 'pembayaranPending'
        ));
    }
}
