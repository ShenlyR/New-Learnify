<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Catatan; // Pastikan nama model kamu memang Catatan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaCatatanController extends Controller
{
    public function index() 
    {
        $siswa = Auth::user()->siswa;
        $notes = $siswa->catatan()->with('materi')->latest()->get();
        return view('siswa.catatan', compact('notes', 'siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_catatan' => 'required|string|max:100',
            'isi_catatan' => 'required|string',
        ]);

        $siswa = Auth::user()->siswa;

        // ✅ PERBAIKAN: Mengubah Catatan:create menjadi Catatan::create
        Catatan::create([
            'id_siswa' => $siswa->id_siswa,
            'id_materi' => $request->id_materi ?? null, 
            'judul_catatan' => $request->judul_catatan,
            'isi_catatan' => $request->isi_catatan,
        ]);

        return back()->with('success', 'Catatan berhasil tersimpan');
    }

    public function update(Request $request, $id)
    {
        $catatan = Catatan::where('id_catatan', $id)
                            ->where('id_siswa', Auth::user()->siswa->id_siswa)
                            ->firstOrFail();
        $catatan->update([
            'judul_catatan' => $request->judul_catatan,
            'isi_catatan' => $request->isi_catatan,
        ]);

        return back()->with('success', 'Catatan berhasil diperbaharui');
    }

    public function destroy($id)
    {
        // ✅ PERBAIKAN: Mengubah Note:: menjadi Catatan:: dan id_note menjadi id_catatan sesuai model bahasa Indonesia kamu
        $catatan = Catatan::where('id_catatan', $id)
                    ->where('id_siswa', Auth::user()->siswa->id_siswa)
                    ->firstOrFail();
        $catatan->delete();

        return back()->with('success', 'Catatan berhasil terhapus');
    }
}