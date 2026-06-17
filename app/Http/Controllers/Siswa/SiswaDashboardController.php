<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        $tingkatKelas = $siswa->tingkat_kelas ?? '10';

        // Total materi sesuai kelas
        $totalMateri = Materi::where('tingkat_kelas', $tingkatKelas)->count();

        // Materi terselesaikan (sudah ada tryout dikerjakan per materi)
        $materiSelesai = $siswa->tryouts()->count();

        // Nilai tertinggi
        $tryoutTertinggi = $siswa->tryouts()
            ->withPivot('nilai')
            ->orderByPivot('nilai', 'desc')
            ->first();

        $nilaiTertinggi = $tryoutTertinggi?->pivot?->nilai ?? null;
        $tryoutTertinggi = $tryoutTertinggi?->nama_tryout ?? null;

        // Jadwal terdekat
        $jadwal = $siswa->kelas?->jadwal;

        // Mentor siswa
        $mentorSaya = $siswa->kelas?->mentor;

        // Di SiswaDashboardController.php
        $kelasId = auth()->user()->siswa?->kelas?->id_kelas ?? 0;
        $jadwalList = Jadwal::whereHas('kelas', function ($query) use ($kelasId) {
            $query->where('id_kelas', $kelasId);
        })
            ->orderBy('hari', 'asc')
            ->take(3)
            ->get();

        // Ambil tingkat kelas siswa (contoh: '10')
        $tingkatKelas = auth()->user()->siswa?->kelas?->tingkat_kelas ?? '10';

        // Ambil 3 materi terbaru berdasarkan tingkat kelas
        $materis = Materi::where('tingkat_kelas', $tingkatKelas)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Tambahkan juga variabel $topSiswa jika belum ada agar tidak memicu error berikutnya
        $topSiswa = Collect([]); // Ganti dengan query top siswa Anda jika ada

        // Baru panggil return view Anda yang sekarang
        return view('siswa.dashboard', compact(
            'siswa',
            'totalMateri',
            'materiSelesai',
            'nilaiTertinggi',
            'tryoutTertinggi',
            'jadwal',
            'mentorSaya',
            'materis',
            'topSiswa'
        ));

    }
}
