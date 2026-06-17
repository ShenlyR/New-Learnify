<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tryout;
use App\Models\Soal;
use App\Models\Mengerjakan;
use Illuminate\Support\Facades\DB;

class SiswaTryoutController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        // Ambil tryout yang terhubung ke kelas siswa
        $tryouts = Tryout::whereHas('kelas', function ($q) use ($siswa) {
                $q->where('kelas.id_kelas', $siswa->id_kelas);
            })
            ->with(['mengerjakan' => function ($q) use ($siswa) {
                $q->where('id_siswa', $siswa->id_siswa);
            }])
            ->latest('tanggal_tryout')
            ->get();

        return view('siswa.tryout.index', compact('tryouts', 'siswa'));
    }

    public function show($id)
    {
        $siswa = Auth::user()->siswa;
        $tryout = Tryout::with('soal')->findOrFail($id);

        // Cek apakah tryout ini memang milik kelas siswa
        $bolehAkses = $tryout->kelas()->where('kelas.id_kelas', $siswa->id_kelas)->exists();
        if (!$bolehAkses) abort(403);

        // Ambil jawaban sebelumnya kalau ada
        $jawabanLama = DB::table('jawaban_siswa')
            ->where('id_siswa', $siswa->id_siswa)
            ->whereIn('id_soal', $tryout->soal->pluck('id_soal'))
            ->pluck('jawaban', 'id_soal');

        $hasil = Mengerjakan::where('id_siswa', $siswa->id_siswa)
            ->where('id_tryout', $id)
            ->first();

        return view('siswa.tryout.show', compact('tryout', 'siswa', 'jawabanLama', 'hasil'));
    }

    public function submit(Request $request, $id)
    {
        $siswa = Auth::user()->siswa;
        $tryout = Tryout::with('soal')->findOrFail($id);

        $bolehAkses = $tryout->kelas()->where('kelas.id_kelas', $siswa->id_kelas)->exists();
        if (!$bolehAkses) abort(403);

        $jawaban = $request->input('jawaban', []);

        // Validasi semua soal harus dijawab
        $soalIds = $tryout->soal->pluck('id_soal')->toArray();
        foreach ($soalIds as $soalId) {
            if (!isset($jawaban[$soalId])) {
                return back()->with('error', 'Harap jawab semua soal sebelum submit!');
            }
        }

        $benar = 0;
        $total = $tryout->soal->count();

        foreach ($tryout->soal as $soal) {
            $jawabanSiswa = $jawaban[$soal->id_soal] ?? null;

            if ($jawabanSiswa === null) continue;

            DB::table('jawaban_siswa')->updateOrInsert(
                ['id_siswa' => $siswa->id_siswa, 'id_soal' => $soal->id_soal],
                ['jawaban' => $jawabanSiswa, 'updated_at' => now(), 'created_at' => now()]
            );

            if ($jawabanSiswa === $soal->jawaban_benar) {
                $benar++;
            }
        }

        $nilai = $total > 0 ? round(($benar / $total) * 100) : 0;

        DB::table('mengerjakan')->updateOrInsert(
            ['id_siswa' => $siswa->id_siswa, 'id_tryout' => $id],
            ['nilai' => $nilai, 'ranking_tryout' => null, 'updated_at' => now(), 'created_at' => now()]
        );

        $rankings = DB::table('mengerjakan')
            ->where('id_tryout', $id)
            ->orderByDesc('nilai')
            ->get();

        foreach ($rankings as $rank => $item) {
            DB::table('mengerjakan')
                ->where('id_siswa', $item->id_siswa)
                ->where('id_tryout', $id)
                ->update(['ranking_tryout' => $rank + 1]);
        }

        return redirect()->route('siswa.tryout.show', $id)
            ->with('success', "Tryout selesai! Nilai kamu: $nilai / 100");
    }
}
