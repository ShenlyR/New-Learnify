<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Tryout; // ✅ Tambahkan ini agar submitTryout tidak error class not found
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaKursusController extends Controller
{
    public function index(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $tingkatKelas = $request->get('kelas', $siswa->tingkat_kelas ?? '10');

        $materis = Materi::where('tingkat_kelas', $tingkatKelas)
            ->with('mentor')
            ->latest()
            ->get();
        
        return view('siswa.kursus', compact('materis', 'tingkatKelas'));
    }

    public function show($id)
    {
        $materi = Materi::with('mentor')->findOrFail($id);
        $siswa = Auth::user()->siswa;
        $notes = $siswa->catatan()->where('id_materi', $id)->get();

        // ✅ PERBAIKAN UTAMA: Load relasi tryouts siswa untuk mengecek data yang sudah dikerjakan
        if ($siswa) {
            $siswa->load('tryouts');
        }

        $tryouts = collect();
        if ($siswa && $siswa->kelas) {
            $tryouts = $siswa->kelas->tryouts()
                             ->with('soal')
                             ->get();
        }

        return view('siswa.detail-kursus', compact('materi', 'notes', 'siswa', 'tryouts'));
    }

    public function submitTryout(Request $request, $id_tryout)
    {
    // ✅ ANTISIPASI: Jika diakses bukan lewat POST (misal lewat refresh GET), amankan alurnya
    if (!$request->isMethod('post')) {
        return redirect()->back()->with('success', "Tryout selesai! Nilai kamu: {$nilai}");
    }

    $siswa  = Auth::user()->siswa;
    $tryout = Tryout::with('soal')->findOrFail($id_tryout);

    // ✅ ANTISIPASI: Pastikan input jawaban tidak null sebelum di-loop
    $jawabanSiswa = $request->input('jawaban', []);

    // Hitung nilai
    $totalSoal  = $tryout->soal->count();
    $benar      = 0;

    foreach ($jawabanSiswa as $id_soal => $jawaban) {
        $soal = $tryout->soal->firstWhere('id_soal', $id_soal);

        // Simpan jawaban siswa
        \App\Models\JawabanSiswa::updateOrCreate(
            ['id_siswa' => $siswa->id_siswa, 'id_soal' => $id_soal],
            ['jawaban'  => $jawaban]
        );

        if ($soal && $soal->jawaban_benar === $jawaban) {
            $benar++;
        }
    }

    // Hitung nilai (skala 100)
    $nilai = $totalSoal > 0 ? round(($benar / $totalSoal) * 100) : 0;

    // Simpan ke tabel mengerjakan
    \App\Models\Mengerjakan::updateOrCreate(
        ['id_siswa' => $siswa->id_siswa, 'id_tryout' => $id_tryout],
        ['nilai'    => $nilai]
    );

    // Update ranking
    $this->updateRanking($id_tryout);

    return back()->with('success', "Tryout selesai! Nilai kamu: {$nilai}");
    }

    private function updateRanking($id_tryout)
    {
        $hasil = \DB::table('mengerjakan')
                    ->where('id_tryout', $id_tryout)
                    ->orderByDesc('nilai')
                    ->get();

        foreach ($hasil as $i => $h) {
            \DB::table('mengerjakan')
               ->where('id_siswa', $h->id_siswa)
               ->where('id_tryout', $id_tryout)
               ->update(['ranking_tryout' => $i + 1]);
        }
    }
}