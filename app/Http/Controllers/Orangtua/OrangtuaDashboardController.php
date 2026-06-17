<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use App\Models\Pembayaran;

class OrangtuaDashboardController extends Controller
{
    public function index()
    {
        $orangtua = Orangtua::where('user_id', auth()->id())->first();
        $pembayaranTerakhir = $orangtua
            ? Pembayaran::where('id_orangtua', $orangtua->id_orangtua)->latest()->first()
            : null;

        return view('orangtua.dashboard', compact('orangtua', 'pembayaranTerakhir'));
    }
}
