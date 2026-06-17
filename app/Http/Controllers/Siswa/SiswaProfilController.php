<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaProfilController extends Controller
{
    public function edit() 
    {
        $siswa = Auth::user()->siswa;
        return view('siswa.profil', compact('siswa'));
    }

    public function update(Request $request)
    {
        $siswa = Auth::user()->siswa;

        $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:12',
            'alamat' => 'nullable|string',
            'asal_sekolah' => 'nullable|string|max:50',
            'tingkat_kelas' => 'nullable|in:10,11,12',
            'foto' => 'nullable|iamge|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name_siswa', 'no_hp', 'alamat', 'asal_sekolah', 'tingkat_kelas'
        ]);

        if($request->hasFile('foto')){
            if($siswa->foto){
                Storage::disk('public')->delete($siswa->foto);
            }

        $siswa->update($data);

        return back()->with('success', 'Profil berhasil diperbarui');
        }
    }
}
