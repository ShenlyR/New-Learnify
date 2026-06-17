<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaMentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::with('kelas.jadwal')->get();
        $siswa = Auth::user()->siswa;

        return view('siswa.mentor', compact('mentors', 'siswa'));
    }

    public function pilih(Request $request, $id)
    {
    // 1. Ambil data profil siswa yang sedang login
    $siswa = Auth::user()->siswa;

    // 2. Cari data mentor berdasarkan ID beserta data kelas miliknya
    $mentor = Mentor::with('kelas')->findOrFail($id);

    // 3. Ambil kelas pertama yang diampu oleh mentor tersebut
    $kelas = $mentor->kelas->first();

    // 4. Jika kelasnya ada, update kolom id_kelas milik siswa
    if ($kelas) {
        $siswa->update([
            'id_kelas' => $kelas->id_kelas
        ]);
    }

    // 5. Kembalikan ke halaman kalender dengan pesan sukses
    return redirect()->route('siswa.kalender')
        ->with('success', 'Berhasil memilih mentor! Jadwal telah ditambahkan ke kalender.');
    }

}
